<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdController;
use Illuminate\Http\Request;

// utk Show Form
Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProdController::class);