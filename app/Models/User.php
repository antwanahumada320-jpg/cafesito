<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ultimo_acceso NO está aquí a propósito: solo lo escribe el sistema (forceFill)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'activo',
    ];

    // Los campos sensibles no salen cuando el usuario se convierte a JSON (API)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Conversión automática de tipos
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'ultimo_acceso'     => 'datetime',
            'activo'            => 'boolean',
            'password'          => 'hashed', // Laravel cifra la clave solo al asignarla
        ];
    }

    // Un usuario pertenece a un rol
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Atajo para preguntar "¿es administrador?" más adelante
    public function esAdministrador(): bool
    {
        return $this->role?->nombre === 'administrador';
    }
}
