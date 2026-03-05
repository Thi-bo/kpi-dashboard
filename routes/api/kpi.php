<?php

use App\Http\Controllers\KpiController;
use App\Http\Middleware\JwtAuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([JwtAuthMiddleware::class])->group(function () {
    Route::get('/kpi', [KpiController::class, 'index'])
        ->name('kpi.index');
});
