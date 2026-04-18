@extends('layout')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="welcome-card">
                <h1 class="mb-4">Buscar Clientes</h1>

                <form action="{{ route('buscarClientePorCuit') }}" method="GET">
                    <div class="mb-3">
                        <label for="cuit" class="form-label">CUIT:</label>
                        <input type="text" class="form-control" id="cuit" name="unCuit" value="{{ $filtros['unCuit'] ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Buscar</button>
                    <a href="{{ route('listarClientes') }}" class="btn btn-outline-secondary">Eliminar filtros</a>
                </form>

                <div class="mt-4">
                    <a href="{{ route('listarClientes', ['mostrarTodos' => 1]) }}" class="btn btn-secondary">Listar todos los clientes</a>
                </div>

                @if($error)
                    <div class="alert alert-warning mt-3">Cliente no encontrado</div>
                @endif

                @php
                    $cuitBuscado = $filtros['unCuit'] ?? '';
                @endphp

                @foreach ($listaClientes as $cliente)
                    <ul class="list-group mt-3">
                        <li class="list-group-item">
                            @if($cuitBuscado !== '')
                                {!! preg_replace('/(' . preg_quote($cuitBuscado, '/') . ')/i', '<mark>$1</mark>', e($cliente->cuit)) !!}
                            @else
                                {{ $cliente->cuit }}
                            @endif
                            <a href="{{ route('editarCliente', ['cliente' => $cliente->id]) }}" class="btn btn-primary btn-sm float-end">Editar cliente</a>
                        </li>
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection