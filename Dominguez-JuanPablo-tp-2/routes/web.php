<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
});


Route::get('/buscarCliente', [ClienteController::class, 'listarClientes'])->name('listarClientes');
Route::get('/buscarClientePorCuit', [ClienteController::class, 'buscarClientePorCuit'])->name('buscarClientePorCuit');

Route::get('/editarCliente/{cliente}', [ClienteController::class, 'editarCliente'])->name('editarCliente');
Route::put('/actualizarCliente/{cliente}', [ClienteController::class, 'actualizarCliente'])->name('actualizarCliente');




Route::get('/comprobantesEmitidos',[VentaController::class,'listarComprobantes'])->name('listarComprobantes');
Route::get('/buscarComprobante',[VentaController::class,'buscarComprobante'])->name('buscarComprobante');

