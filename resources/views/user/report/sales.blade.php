@extends('user.dashboard')

@section('content')
<div id="layoutSidenav_content" class="p-6">

    <!-- Título y botón volver -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🛒 Reporte de Ventas</h1>
        <a href="{{ route('select') }}" 
           class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Volver
        </a>
    </div>

    <!-- Filtros -->
    <form method="GET" action="{{ route('reportes.ventas') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Filtrar por rango</label>
            <select name="rango" onchange="this.form.submit()" class="mt-1 form-select w-full border-gray-300 rounded">
                <option value="">Todos</option>
                <option value="dia" @if(request('rango') == 'dia') selected @endif>Hoy</option>
                <option value="semana" @if(request('rango') == 'semana') selected @endif>Últimos 7 días</option>
                <option value="mes" @if(request('rango') == 'mes') selected @endif>Últimos 30 días</option>
                <option value="ano" @if(request('rango') == 'ano') selected @endif>Este Año</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Tipo de producto</label>
            <select name="tipo" onchange="this.form.submit()" class="mt-1 form-select w-full border-gray-300 rounded">
                <option value="">Todos</option>
                <option value="composta" @if(request('tipo') == 'composta') selected @endif>Composta</option>
                <option value="humus" @if(request('tipo') == 'humus') selected @endif>Humus</option>
                <option value="abono_organico" @if(request('tipo') == 'abono_organico') selected @endif>Abono Orgánico</option>
            </select>
        </div>
    </form>

    <!-- Tabla -->
    @if ($ventas->count())
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full table-auto text-sm text-center border">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-2">Fecha</th>
                    <th class="p-2">Cliente</th>
                    
                    <th class="p-2">Total</th>
                    <th class="p-2">Detalles</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($ventas as $venta)
                <tr>
                    <td class="p-2">{{ $venta->created_at ?? '-' }}</td>
                    <td class="p-2">{{ $venta->client ? $venta->client->name : 'N/A' }}</td>
                    
                    <td class="p-2">${{ number_format($venta->total, 2) }}</td>
                    <td class="p-2 text-left">
                        <ul class="list-disc list-inside text-gray-700">
                            @foreach ($venta->details as $detail)
                                @php
                                    $type = strtolower($detail->fertilizer->type ?? '');
                                @endphp
                                @if(empty(request('tipo')) || request('tipo') == $type)
                                    <li>
                                        {{ $detail->fertilizer->title ?? 'Sin producto' }} 
                                        ({{ $detail->amout }} unidades) - 
                                        ${{ number_format($detail->subtotal, 2) }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="mt-6">
        {{ $ventas->withQueryString()->links() }}
    </div>

    @else
        <p class="text-center text-gray-600 mt-8">No se encontraron ventas registradas.</p>
    @endif

</div>
@endsection
