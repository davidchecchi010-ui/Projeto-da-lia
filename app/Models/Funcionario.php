<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    protected $table = 'funcionario';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'cargo',
        'cpf',
        'foto',
        'departamento',
        'salario',
        'data_admissao',
    ];

    protected function casts(): array
    {
        return [
            'salario' => 'decimal:2',
            'data_admissao' => 'date',
        ];
    }
}
