<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ComentarioAdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/queja',[ComentarioController::class,'create'])
      ->defaults('tipo','Queja')
      ->name('queja');

Route::get('/reconocimiento',[ComentarioController::class,'create'])
      ->defaults('tipo','Reconocimiento')
      ->name('reconocimiento');

/* Guardar comentario */

Route::post('/comentarios/store', [ComentarioController::class, 'store'])->name('comentario.store');

Route::middleware(['auth'])->prefix('admin')->group(function(){

    Route::get('/dashboard',[DashboardController::class,'index'])
        ->name('admin.dashboard');

    Route::get('/comentarios',[ComentarioAdminController::class,'index'])
        ->name('admin.comentarios');

});


Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect('/admin/dashboard');
})->name('dashboard');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__.'/auth.php';