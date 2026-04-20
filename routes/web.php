<?php

use App\Http\Controllers\BackendController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Router;


Route::get('/', function () {
    return view('welcome');
});


