<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'prenom',
        'email',
        'password',
        'telephone',
        'role_id',
        'service_id',
        'is_active'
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
            'is_active' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function getFullNameAttribute(): string
    {
        return "{$this->name} {$this->prenom}";
    }

    public function isAdmin(): bool
    {
        return $this->role?->nom === 'Administrateur';
    }

    public function isSecretariat(): bool
    {
        return $this->role?->nom === 'Secrétariat';
    }

    public function isResponsable(): bool
    {
        return $this->role?->nom === 'Responsable';
    }
}
