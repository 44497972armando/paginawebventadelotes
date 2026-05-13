<?php

use App\Http\Controllers\Api\v1\Web\WebController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/web')->name('api.v1.web.')->middleware('throttle:120,1')->group(function () {
    
    // Lista de proyectos
    Route::get('projects', [WebController::class, 'index'])->name('projects.index');
    
    // Detalle de un proyecto
    Route::get('projects/{id}', [WebController::class, 'show'])->name('projects.show');
    
    // Servicio de archivos (assets)
    Route::get('projects/{projectId}/assets/{assetId}', [WebController::class, 'assetsShow'])->name('projects.assets.show');
});
