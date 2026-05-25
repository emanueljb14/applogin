<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\UserController;
use App\Models\Career;

Route::get('/', function () {

    // 2. Consultamos todas las carreras de la base de datos
    $careers = Career::all();

    // 3. Retornamos la vista, pero esta vez le adjuntamos la variable
    return view('register', compact('careers'));

});

Route::get('/register', [App\Http\Controllers\UserController::class, 'create'])->name('register');

Route::post('/register', [App\Http\Controllers\UserController::class, 'store']);