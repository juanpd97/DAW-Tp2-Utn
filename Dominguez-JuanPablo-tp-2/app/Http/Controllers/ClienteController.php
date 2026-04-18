<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function listarClientes(Request $request)
    {
        $listaClientes = collect();

        if ($request->boolean('mostrarTodos')) {
            $listaClientes = Cliente::all();
        }

        return view('buscarClienteView', [
            'listaClientes' => $listaClientes,
            'error' => false,
            'filtros' => [
                'unCuit' => '',
            ],
        ]);
    }


    public function buscarClientePorCuit(Request $request)
    {
        $cuit = trim((string) $request->input('unCuit', ''));

        if ($cuit === '') {
            return view('buscarClienteView', [
                'listaClientes' => collect(),
                'error' => false,
                'filtros' => [
                    'unCuit' => '',
                ],
            ]);
        }

        $listaClientes = Cliente::where('cuit', 'like', '%' . $cuit . '%')->get();

        return view('buscarClienteView', [
            'listaClientes' => $listaClientes,
            'error' => $listaClientes->isEmpty(),
            'filtros' => [
                'unCuit' => $cuit,
            ],
        ]);
    }
    


    public function editarCliente($idCliente)
    {
        $cliente = Cliente::find($idCliente);
        $exito = false;
        return view('editarClienteView', ['cliente' => $cliente , 'exito' =>false]);
    }

    public function actualizarCliente(Request $request, $idCliente){
        $cliente = Cliente::find($idCliente);

        $cliente->direccion = $request->input('direccion');
        $cliente->email = $request->input('email');

        $cliente->save();

        $exito = true;
        return view('editarClienteView', ['cliente' => $cliente, 'exito'=> true]);
    }
   
}
