<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function owners()
    {
        return $this->hasMany(Owner::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isReader(): bool
    {
        return $this->role === 'reader';
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }
}
