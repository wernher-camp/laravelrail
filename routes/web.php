<?php

use App\Models\Movie;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;




// GET todos los registros
Route::get('/movies', [MovieController::class, 'index']);

// GET mediante el ID
Route::get('/movies/{id}', [MovieController::class, 'show']);

// POST nuevo objeto
Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');

//put modificar o actualizar un registro en la base de datos
route::put('/movies/{id}', [MovieController::class, 'modificar']);

//eliminar mediante delete
route::delete('/movies/{id}', [MovieController::class, 'eliminar']);


Route::get('/', function () {
    return view('welcome');

});



