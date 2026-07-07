<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_registro',
        'asunto_largo',
        'asunto_corto',
        'cbu',
        'legajo',
        'linea_generada',
    ];
}
