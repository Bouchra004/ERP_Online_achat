<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\Role;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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

    // Relation : un utilisateur a un client
    public function client()
    {
        return $this->hasOne(Client::class);
    }

    // Vérifie si l'utilisateur est admin
    public function isAdmin(): bool
    {
        return $this->role === Role::ADMIN->value;
    }

    // Vérifie si l'utilisateur est agent
    public function isAgent(): bool
    {
        return $this->role === Role::AGENT->value;
    }

    // Vérifie si l'utilisateur est client
    public function isClient(): bool
    {
        return $this->role === Role::CLIENT->value;
    }
}