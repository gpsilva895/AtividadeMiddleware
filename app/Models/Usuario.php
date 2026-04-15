<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';

    protected $fillable = [
        'nome_usuario',
        'email_usuario',
        'telefone_usuario',
        'data_nascimento_usuario',
        'senha_usuario',
    ];
}