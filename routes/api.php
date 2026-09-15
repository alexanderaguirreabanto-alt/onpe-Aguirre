<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(OnpeController::class)->group( function() {
    Route::get('grupo_votacion/{id}', 'grupo_votacion');
});
