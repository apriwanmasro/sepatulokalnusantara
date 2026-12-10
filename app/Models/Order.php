<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['user_id', 'order_number', 'recipient', 'phone', 'address', 'payment_method', 'payment_status', 'order_status', 'total', 'confirmed_at', 'qc_at', 'shipped_at', 'completed_at', 'courier', 'tracking_number', 'midtrans_order_id', 'midtrans_transaction_id', 'midtrans_snap_token', 'midtrans_payment_url', 'payment_expires_at'];
    protected $casts = ['total' => 'integer', 'confirmed_at' => 'datetime', 'qc_at' => 'datetime', 'shipped_at' => 'datetime', 'completed_at' => 'datetime', 'payment_expires_at' => 'datetime'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
