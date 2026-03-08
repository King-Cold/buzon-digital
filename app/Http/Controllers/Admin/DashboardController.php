<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;

class DashboardController extends Controller
{

public function index()
{

$total = Comentario::count();
$quejas = Comentario::where('tipo','Queja')->count();
$reconocimientos = Comentario::where('tipo','Reconocimiento')->count();

$comentarios = Comentario::latest()->get();

return view('admin.dashboard', compact(
'total',
'quejas',
'reconocimientos',
'comentarios'
));

}

}