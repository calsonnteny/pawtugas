<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function subtotal(): float
    {
        return (float) $this->items()->with('product')->get()
            ->sum(fn ($item) => $item->quantity * ($item->product?->price ?? 0));
    }

    public function itemCount(): int
    {
        return (int) $this->items()->sum('quantity');
    }
}
