<?php

use Illuminate\Support\Facades\Route;
use Modules\QueryBuilder\Http\Controllers\QueryBuilderController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('querybuilders', QueryBuilderController::class)->names('querybuilder');
});
