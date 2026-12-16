<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tipo_usuario_id', 'nombre', 'apellido', 'direccion_1', 'direccion_2', 'telefono_1', 'telefono_2', 'pais', 'estado', 'postal', 'cedula', 'cedula_vencimiento', 'rif', 'rif_vencimiento', 'pasaporte', 'pasaporte_vencimiento', 'foto', 'nacionalidad', 'genero', 'ofertas', 'terminos', 'activado_el', 'email', 'alerta_login', 'email_verified_at', 'password'
    ];


    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'alerta_login' => 'boolean',
    ];
}
