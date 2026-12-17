<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * المستخدم (أدمن أو لاعب). الصلاحيات بتتحدد من عمود role.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    /** هل المستخدم أدمن / مدرب؟ */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** ملف اللاعب المرتبط بالحساب (لو المستخدم لاعب) */
    public function player()
    {
        return $this->hasOne(Player::class);
    }
}
