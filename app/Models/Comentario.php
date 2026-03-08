<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{

   protected $fillable = [
'nombre',
'sexo',
'area',
'turno',
'tipo',
'comentario'
];

}