<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{

    public function create($tipo)
    {
        return view('comentarios.form', compact('tipo'));
    }

public function store(Request $request)
{

Comentario::create([

'nombre' => $request->nombre,
'sexo' => $request->sexo,
'area' => $request->area,
'turno' => $request->turno,
'tipo' => $request->tipo,
'comentario' => $request->comentario

]);

return redirect()->back()->with('success','Mensaje enviado correctamente');

}

}