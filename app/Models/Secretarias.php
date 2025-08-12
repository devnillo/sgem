<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Secretarias extends Authenticatable 
{
    // protected $with = ['users'];
    protected $table = 'secretarias';
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'municipio',
        'estado',
        'bairro',
        'endereco',
        'cep',
        'numero',
        'password',
    ];

    public function users(): hasMany
    {
        return $this->hasMany(User::class, 'secretaria_id');
    }
    public function pessoas(): hasMany
    {
        return $this->hasMany(Pessoa::class, 'secretaria_id');
    }
    public function escolas(): HasMany
    {
        return $this->hasMany(Escola::class);
    }
    protected $hidden = [
        'password',
    ];

}
