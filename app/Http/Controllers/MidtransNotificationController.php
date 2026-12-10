<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $notification = $request->all();
        $signatureKey = config('services.midtrans.signature_key');

        if (! $signatureKey || empty($notification['signature_key']) || empty($notification['order_id']) || empty($notification['status_code']) || ! isset($notification['gross_amount'])) {
            return response()->json(['message' => 'Invalid notification.'], 400);
        }

        $expectedSignature = hash(
            'sha512',
            $notification['order_id'] . $notification['status_code'] . $notification['gross_amount'] . $signatureKey
        );

        if (! hash_equals($expectedSignature, $notification['signature_key'])) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $order = Order::where('midtrans_order_id', $notification['order_id'])->first();
        if (! $order) {
            $order = Order::where('order_number', $notification['order_id'])->first();
        }

        if (! $order) {
            return response()->json(['message' => 'Unknown or deleted order ignored.']);
        }

        if ((int) round((float) $notification['gross_amount']) !== (int) $order->total) {
            return response()->json(['message' => 'Order amount does not match.'], 404);
        }

        DB::transaction(function () use ($order, $notification) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
            if (
                $lockedOrder->midtrans_order_id !== $notification['order_id'] &&
                $lockedOrder->order_number !== $notification['order_id']
            ) {
                return;
            }
            $transactionStatus = $notification['transaction_status'] ?? '';
            $fraudStatus = $notification['fraud_status'] ?? 'accept';

            if (in_array($lockedOrder->payment_status, ['berhasil', 'bayar_di_tempat'], true)) {
                return;
            }

            $updates = [
                'midtrans_transaction_id' => $notification['transaction_id'] ?? $lockedOrder->midtrans_transaction_id,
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

        return response()->json(['message' => 'Notification processed.']);
    }
}
