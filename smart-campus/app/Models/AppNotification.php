<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'url', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];

    public static function send(int $userId, string $title, string $message, ?string $url = null): self
    {
        return static::create(['user_id' => $userId, 'title' => $title, 'message' => $message, 'url' => $url]);
    }
}
