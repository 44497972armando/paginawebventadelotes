<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('app');
})->name('home');

Route::inertia('/welcome', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('welcome');

Route::get('/proyecto/{id}', function ($id) {
    $project = \App\Models\Project::with(['projectType', 'blocks.lots.status', 'assets', 'lots.status', 'lots.assets'])->findOrFail($id);
    $allProjects = \App\Models\Project::with(['assets', 'lots.status'])->get();
    return view('proyecto', compact('project', 'allProjects'));
})->name('public.project.show');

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

Route::get('/admin/inventory', [\App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('admin.inventory.index');
Route::get('/admin/inventory/project/{id}', [\App\Http\Controllers\Admin\InventoryController::class, 'showProject'])->name('admin.inventory.project.show');
Route::post('/admin/inventory/project', [\App\Http\Controllers\Admin\InventoryController::class, 'storeProject'])->name('admin.inventory.project.store');
Route::put('/admin/inventory/project/{id}', [\App\Http\Controllers\Admin\InventoryController::class, 'updateProject'])->name('admin.inventory.project.update');

Route::post('/admin/inventory/project/{id}/lot', [\App\Http\Controllers\Admin\InventoryController::class, 'storeLot'])->name('admin.inventory.project.lot.store');
Route::put('/admin/inventory/project/{id}/lot/{lot}', [\App\Http\Controllers\Admin\InventoryController::class, 'updateLot'])->name('admin.inventory.project.lot.update');
Route::delete('/admin/inventory/project/{id}/lot/{lot}', [\App\Http\Controllers\Admin\InventoryController::class, 'destroyLot'])->name('admin.inventory.project.lot.destroy');

Route::post('/admin/inventory/project/{id}/asset', [\App\Http\Controllers\Admin\InventoryController::class, 'uploadAsset'])->name('admin.inventory.project.asset.store');
Route::post('/admin/inventory/project/{id}/lot/{lot}/asset', [\App\Http\Controllers\Admin\InventoryController::class, 'uploadLotAsset'])->name('admin.inventory.project.lot.asset.store');
Route::delete('/admin/inventory/asset/{asset}', [\App\Http\Controllers\Admin\InventoryController::class, 'destroyAsset'])->name('admin.inventory.asset.destroy');

// Configuración Global
Route::get('/admin/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings.index');
Route::post('/admin/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');
Route::post('/admin/settings/save-ajax', [\App\Http\Controllers\Admin\SettingsController::class, 'saveAjax'])->name('admin.settings.saveAjax');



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
