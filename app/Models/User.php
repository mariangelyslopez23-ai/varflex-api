<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use OwenIt\Auditing\Contracts\Auditable; // 👈 Agrega
use OwenIt\Auditing\Auditable as AuditableTrait; // 👈 Agrega

class User extends Authenticatable implements Auditable // 👈 implements
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
     use AuditableTrait; // 👈 Agrega

    protected $fillable = ['cedula', 'name', 'apellido', 'email', 'telefono', 'password', 'activo'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean',
    ];

    // 👇 Relación: Un usuario puede ser un Operador 👇
    public function operador()
    {
        return $this->hasOne(Operador::class);
    }
} // <-- Única llave de cierre de la clase al final
