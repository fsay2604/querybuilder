<?php

use Illuminate\Support\Facades\Route;
use Modules\QueryBuilder\Http\Controllers\QueryBuilderController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('querybuilders', QueryBuilderController::class)->names('querybuilder');
});
