<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UsersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('modulos.users.ingresar');
});

// Route::get('CrearUsuario', [UsersController::class, 'create']);

Auth::routes();

Route::get('Inicio', [UsersController::class, 'ajustes']);
Route::post('Inicio', [UsersController::class, 'ActualizarAjustes']);

Route::get('mis_datos', function(){
    return view('modulos.users.mis_datos');
});
