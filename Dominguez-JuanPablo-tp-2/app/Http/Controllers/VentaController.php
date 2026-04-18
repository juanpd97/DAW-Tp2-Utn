<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function listarComprobantes(Request $request)
    {
        $resultados = collect();

        if ($request->boolean('mostrarTodos')) {
            $resultados = Venta::all();
        }

        return view('comprobantesEmitidosView', [
            'resultados' => $resultados,
            'noEncontrado' => false,
            'filtros' => [
                'cuitCliente' => '',
                'fechaInicio' => '',
                'fechaFin' => '',
            ],
        ]);

    }


    public function buscarComprobante(Request $request)
    {
        $cuitCliente = trim((string) $request->input('cuitCliente', ''));
        $fechaInicio = trim((string) $request->input('fechaInicio', ''));
        $fechaFin = trim((string) $request->input('fechaFin', ''));

        $seAplicoFiltro = $cuitCliente !== '' || $fechaInicio !== '' || $fechaFin !== '';

        if (!$seAplicoFiltro) {
            return view('comprobantesEmitidosView', [
                'resultados' => collect(),
                'noEncontrado' => false,
                'filtros' => [
                    'cuitCliente' => '',
                    'fechaInicio' => '',
                    'fechaFin' => '',
                ],
            ]);
        }

        $query = Venta::query();

        if ($cuitCliente !== '') {
            $query->where('cuitCliente', 'like', '%' . $cuitCliente . '%');
        }

        if ($fechaInicio !== '') {
            $query->whereDate('fecha', '>=', $fechaInicio);
        }

        if ($fechaFin !== '') {
            $query->whereDate('fecha', '<=', $fechaFin);
        }

        $resultados = $query->get();

        return view('comprobantesEmitidosView', [
            'resultados' => $resultados,
            'noEncontrado' => $resultados->isEmpty(),
            'filtros' => [
                'cuitCliente' => $cuitCliente,
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin,
            ],
        ]);
    }
}
