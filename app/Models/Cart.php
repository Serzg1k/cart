<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'guest_token',
        'status',
        'last_activity_at',
    ];

    protected $casts = [
        'last_activity_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Computed total price
    public function getTotalAttribute(): float
    {
        // Calculate cart total price
        return $this->items->sum(fn (CartItem $item) => $item->quantity * $item->price);
    }

    // Scope for active carts
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
