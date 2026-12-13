<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'slug', 'description', 'address', 'city', 'postal_code', 'phone'];

    protected static function booted(): void
    {
        static::creating(function (Shop $shop) {
            $shop->slug ??= Str::slug($shop->name).'-'.Str::lower(Str::random(4));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
