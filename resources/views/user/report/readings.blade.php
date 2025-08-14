@extends('user.dashboard')

@section('content')
<div id="layoutSidenav_content" class="p-6">

    <!-- Título y botón volver -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📊 Reporte de Lecturas IoT</h1>
        <a href="{{ route('select') }}" 
           class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Volver
        </a>
    </div>

    <!-- Filtros -->
    <form method="GET" action="{{ route('reportes.lecturas') }}" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Filtrar por rango</label>
            <select name="rango" onchange="this.form.submit()" class="mt-1 form-select w-full border-gray-300 rounded">
                <option value="">Ultimos 20 datos</option>
                <option value="dia" @if(request('rango') == 'dia') selected @endif>Hoy</option>
                <option value="semana" @if(request('rango') == 'semana') selected @endif>Últimos 7 días</option>
                <option value="mes" @if(request('rango') == 'mes') selected @endif>Últimos 30 días</option>
            </select>
        </div>
    </form>

    <!-- Tabla -->
    @if ($lecturas->count())
    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full table-auto text-sm text-center border">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-2">Temp. DHT (°C)</th>
                    <th class="p-2">Humedad (%)</th>
                    <th class="p-2">MQ-135</th>
                    <th class="p-2">Calidad del Aire</th>
                    <th class="p-2">Temp. DS18B20 (°C)</th>
                    <th class="p-2">Humedad Suelo</th>
                    <th class="p-2">Fecha</th>
                    <th class="p-2">Hora</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($lecturas as $row)
                <tr>
                    <td class="p-2">{{ $row->temperature }}</td>
                    <td class="p-2">{{ $row->humidity }}</td>
                    <td class="p-2">{{ $row->mq135 }}</td>
                    <td class="p-2">{{ $row->air_quality_status }}</td>
                    <td class="p-2">{{ $row->ds18b20_temp }}</td>
                    <td class="p-2">{{ $row->soil_moisture }}</td>
                    <td class="p-2">{{ $row->date }}</td>
                    <td class="p-2">{{ $row->time }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Paginación -->


    @else
        <p class="text-center text-gray-600 mt-8">No se encontraron lecturas registradas.</p>
    @endif

</div>
@endsection
