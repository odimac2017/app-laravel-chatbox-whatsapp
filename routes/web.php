<?php

use App\Http\Controllers\ContactoController;
use App\Http\Controllers\UsuarioContoller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuario', [UsuarioContoller::class, 'listar']);
Route::get('/usuario/crear', [UsuarioContoller::class, 'crear']);
Route::post('/usuario', [UsuarioContoller::class, 'guardar']);
Route::get('/usuario/{id}', [UsuarioContoller::class, 'mostrar']);
Route::get('/usuario/{id}/editar', [UsuarioContoller::class, 'editar']);
Route::put('/usuario/{id}', [UsuarioContoller::class, 'modificar']);
Route::delete('/usuario/{id}', [UsuarioContoller::class, 'eliminar']);

route::resource('contacto', ContactoController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
