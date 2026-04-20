<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QueriesController;
use App\Http\Middleware\CheckValueInHeader;
use App\Http\Middleware\LogRequest;
use App\Http\Middleware\UpperCaseName;
use Illuminate\Support\Facades\Route;

Route::get( '/backend', [ BackendController::class, 'getAll' ] );
Route::get( '/backend/{id?}', [ BackendController::class, 'get' ] );
Route::post( '/backend', [ BackendController::class, 'create' ] );
Route::put( '/backend/{id?}', [ BackendController::class, 'update' ] );
Route::delete( '/backend/{id?}', [ BackendController::class, 'delete' ] );

Route::get( '/query', [ QueriesController::class, 'getAll' ] )
->middleware( 'checkValue:4545,pato' );

Route::get( '/query/{id?}', [ QueriesController::class, 'getId' ] );
Route::get( '/query/method/names', [ QueriesController::class, 'getNames' ] );
Route::get( '/query/method/search/{name}/{precio}', [ QueriesController::class, 'searchName' ] );
Route::get( '/query/method/searchString/{value}', [ QueriesController::class, 'searchString' ] );
Route::get( '/query/method/join', [ QueriesController::class, 'join' ] );
Route::post( '/query/method/avancedSearch', [ QueriesController::class, 'avancedSearch' ] );
Route::post( '/query', [ QueriesController::class, 'create' ] );
Route::put( '/query/{id?}', [ QueriesController::class, 'update' ] );

Route::apiResource( '/products', ProductController::class )->middleware('jwt.auth');

Route::post( '/register', [ AuthController::class, 'register' ] );
Route::post( '/login', [ AuthController::class, 'login' ] )->name( 'login' );
Route::middleware("jwt.auth")->group(function(){
      Route::get("/who",[AuthController::class, 'who']);
});