<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/ingreso', function () {
    return view('ingreso');
});

Route::post('/ingreso', function () {
    return redirect('/ejemplo');
});

Route::get('/ejemplo', function () {
    return view('ejemplo');
});

Route::get('/registro', function () {
    return view('registro');
});

Route::get('/recuperar', function () {
    return view('recuperar');
});

Route::get('/clientes', function () {
    return view('clientes');
});

Route::get('/cliente-nuevo', function () {
    return view('cliente-nuevo');
});

Route::get('/cliente-historial', function () {
    return view('cliente-historial');
});

Route::get('/usuario-editar', function () {
    return view('usuario-editar');
});

Route::get('/lotes', function () {
    return view('lotes');
});

Route::get('/lote-nuevo', function () {
    return view('lote-nuevo');
});

Route::get('/pagos', function () {
    return view('pagos');
});

Route::get('/pago-nuevo', function () {
    return view('pago-nuevo');
});

Route::get('/pago-detalle', function () {
    return view('pago-detalle');
});

Route::get('/reportes', function () {
    return view('reportes');
});



Route::get('/contratos', function () {
    return view('contratos');
});

Route::get('/asesores', function () {
    return view('asesores');
});

Route::get('/marketing', function () {
    return view('marketing');
});

require __DIR__.'/settings.php';
