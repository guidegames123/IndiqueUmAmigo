<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndicacaoModel extends Model
{
    use HasFactory;

    protected $table = 'indicacoes'; // nome da tabela no banco
    protected $fillable = ['nome', 'email', 'telefone'];
}
