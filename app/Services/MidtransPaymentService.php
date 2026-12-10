<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MidtransPaymentService
{
    public function createPayment(Order $order, ?string $gatewayOrderId = null): void
    {
        $this->configure();

        $order->loadMissing(['user', 'items']);
        $gatewayOrderId ??= $order->order_number;
        $enabledPayments = $order->payment_method === 'qris'
            ? ['other_qris']
            : ['bank_transfer'];

        $response = Snap::createTransaction([
            'transaction_details' => [
                'order_id' => $gatewayOrderId,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => $item->product_slug.'-'.$item->size,
                'price' => (int) $item->unit_price,
                'quantity' => (int) $item->quantity,
                'name' => $item->product_name.' (ukuran '.$item->size.')',
            ])->all(),
            'customer_details' => [
                'first_name' => $order->recipient,
                'email' => $order->user->email,
                'phone' => $order->phone,
            ],
            'enabled_payments' => $enabledPayments,
            'callbacks' => [
                'finish' => url(route('orders.payment', $order, false)),
            ],
            'expiry' => [
                'unit' => 'hour',
                'duration' => 24,
            ],
        ]);

        if (empty($response->redirect_url)) {
            throw new RuntimeException('Midtrans did not return a payment URL.');
        }

        $order->forceFill([
            'midtrans_order_id' => $gatewayOrderId,
            'midtrans_transaction_id' => $response->transaction_id ?? null,
            'midtrans_snap_token' => $response->token ?? null,
            'midtrans_payment_url' => $response->redirect_url,
            'payment_expires_at' => now()->addHours(24),
        ])->save();
    }

    /** Cancel a pending Snap session/transaction before deleting or replacing its payment method. */
    public function cancelPayment(Order $order): void
    {
        if (! $order->midtrans_snap_token && ! $order->midtrans_payment_url && ! $order->midtrans_order_id) {
            return;
        }

        $this->configure();
        $token = $order->midtrans_snap_token ?: $this->snapTokenFromUrl($order->midtrans_payment_url);

        if ($token) {
            $response = Http::timeout(15)
                ->withHeaders([
                    'Authorization' => Config::$serverKey,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post(Config::getSnapBaseUrl().'/transactions/'.rawurlencode($token).'/cancel');

            if ($response->successful() || in_array('token already canceled', $response->json('error_messages', []), true)) {
                return;
            }

            $messages = $response->json('error_messages', []);
            if (in_array('Transaction is on progress', $messages, true) || in_array('token not found', $messages, true)) {
                $this->cancelPendingTransaction($order);
                return;
            }

            throw new RuntimeException('Midtrans could not cancel the existing payment session.');
        }

        $this->cancelPendingTransaction($order);
    }

    /** Fetch the authoritative transaction state directly from Midtrans. */
    public function syncStatus(Order $order): void
    {
        if (! $order->midtrans_order_id || $order->payment_status === 'berhasil') {
            return;
        }

        $this->configure();
        $status = Transaction::status($order->midtrans_order_id);

        if ((int) round((float) ($status->gross_amount ?? 0)) !== (int) $order->total) {
            throw new RuntimeException('Midtrans transaction amount does not match the order.');
        }

        DB::transaction(function () use ($order, $status) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $lockedOrder || in_array($lockedOrder->payment_status, ['berhasil', 'bayar_di_tempat'], true)) {
                return;
            }

            $transactionStatus = $status->transaction_status ?? '';
            $fraudStatus = $status->fraud_status ?? 'accept';
            $updates = [
                'midtrans_transaction_id' => $status->transaction_id ?? $lockedOrder->midtrans_transaction_id,
            ];

            if (in_array($transactionStatus, ['settlement', 'capture'], true) && $fraudStatus === 'accept') {
                $updates['payment_status'] = 'berhasil';
                $updates['order_status'] = 'confirmed';
                $updates['confirmed_at'] = $lockedOrder->confirmed_at ?? now();
            } elseif ($transactionStatus === 'pending') {
                $updates['payment_status'] = 'menunggu_pembayaran';
            } elseif (in_array($transactionStatus, ['expire', 'deny', 'cancel'], true)) {
                $updates['payment_status'] = $transactionStatus === 'expire' ? 'kedaluwarsa' : 'gagal';
                $updates['order_status'] = 'payment_failed';
            }

            $lockedOrder->forceFill($updates)->save();
        });
    }

    public function configure(): void
    {
        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY is not configured.');
        }

        Config::$serverKey = $serverKey;
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
    }

    private function cancelPendingTransaction(Order $order): void
    {
        if (! $order->midtrans_order_id) {
            return;
        }

        $status = Transaction::status($order->midtrans_order_id);
        if ((int) round((float) ($status->gross_amount ?? 0)) !== (int) $order->total) {
            throw new RuntimeException('Midtrans transaction amount does not match the order.');
        }

        $transactionStatus = $status->transaction_status ?? '';
        if (in_array($transactionStatus, ['settlement', 'capture'], true) && ($status->fraud_status ?? 'accept') === 'accept') {
            $this->syncStatus($order);
            throw new \DomainException('Pesanan sudah dibayar dan tidak dapat diubah.');
        }

        if (in_array($transactionStatus, ['cancel', 'expire', 'deny'], true)) {
            return;
        }

        if ($transactionStatus !== 'pending') {
            throw new RuntimeException('Status transaksi Midtrans belum aman untuk dibatalkan.');
        }

        $result = Transaction::cancel($order->midtrans_order_id);
        if (($result->transaction_status ?? null) === 'cancel' || (string) ($result->status_code ?? '') === '200') {
            return;
        }

        if (in_array($result->transaction_status ?? '', ['settlement', 'capture'], true)) {
            $this->syncStatus($order);
            throw new \DomainException('Pesanan sudah dibayar dan tidak dapat diubah.');
        }

        throw new RuntimeException('Midtrans did not confirm cancellation of the pending transaction.');
    }

    private function snapTokenFromUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        $token = is_string($path) ? basename($path) : '';

        return $token !== '' ? $token : null;
    }
}
