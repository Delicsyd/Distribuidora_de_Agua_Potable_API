<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\CatalogoController;

Route::get('/cliente/login', [GoogleController::class, 'login'])->name('cliente.login');
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
Route::post('/cliente/logout', [GoogleController::class, 'logout'])
    ->middleware('auth:cliente')
    ->name('cliente.logout');
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

Route::get('/catalogo/{id}', [CatalogoController::class, 'detalle'])->name('catalogo.detalle');
