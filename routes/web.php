<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrdenController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\PagoController;

Route::get('/', function () {
    return redirect()->route('login.form');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (!session('usuario_id')) {
        return redirect()->route('login.form');
    }
    return view('dashboard');
})->name('dashboard');

Route::resource('usuarios', UsuarioController::class);
Route::resource('materiales', MaterialController::class);
Route::resource('ordenes', OrdenController::class)
    ->parameters(['ordenes' => 'orden']);
Route::resource('asistencias', AsistenciaController::class);
Route::resource('pagos', PagoController::class);
