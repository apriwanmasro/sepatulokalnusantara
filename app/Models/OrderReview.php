<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReview extends Model
{
    protected $fillable = [
        'order_item_id', 'user_id', 'rating', 'fit', 'material_rating', 'comfort_rating',
        'craftsmanship_rating', 'tags', 'title', 'body', 'photos', 'submitted_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'material_rating' => 'integer',
        'comfort_rating' => 'integer',
        'craftsmanship_rating' => 'integer',
        'tags' => 'array',
        'photos' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
