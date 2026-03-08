<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;

class ComentarioAdminController extends Controller
{

    public function index()
    {

        $comentarios = Comentario::latest()->get();

        return view('admin.comentarios', compact('comentarios'));
    }

}