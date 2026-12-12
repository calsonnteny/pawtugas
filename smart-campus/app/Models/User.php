<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'nim_nip'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isDosen(): bool { return $this->role === 'dosen'; }
    public function isMahasiswa(): bool { return $this->role === 'mahasiswa'; }
    public function letterRequests() { return $this->hasMany(LetterRequest::class); }
    public function appNotifications() { return $this->hasMany(AppNotification::class)->latest(); }
    public function unreadCount(): int { return $this->appNotifications()->whereNull('read_at')->count(); }
}
