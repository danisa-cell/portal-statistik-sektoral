<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'ms_pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'id_role',
        'nip',
        'nama',
        'email',
        'no_whatsapp',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
