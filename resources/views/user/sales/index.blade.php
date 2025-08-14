@extends('user.dashboard')

@section('content')
<div id="layoutSidenav_content" class="p-3">
    <h1 class="text-2xl font-bold mb-4">Historial de Ventas</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border bg-white">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">Cliente</th>
                    <th class="px-4 py-2 border">Producto</th>
                    <th class="px-4 py-2 border">Cantidad</th>
                    <th class="px-4 py-2 border">Precio Unitario</th>
                    <th class="px-4 py-2 border">Subtotal</th>
                    <th class="px-4 py-2 border">Total Venta</th>
                    <th class="px-4 py-2 border">Pago</th>
                    <th class="px-4 py-2 border">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                    @foreach($sale->details as $index => $detail)
                        <tr>
                            @if($index === 0)
                                <td class="border px-4 py-2" rowspan="{{ $sale->details->count() }}">
                                    {{ $sale->client->name }} {{ $sale->client->firstLastName }} {{ $sale->client->secondLastName }}
                                </td>
                            @endif

                            <td class="border px-4 py-2">{{ $detail->fertilizer->title ?? 'Producto eliminado' }}</td>
                            <td class="border px-4 py-2">{{ $detail->amout }}</td>

                            @php
                                $subtotal = (float) $detail->subtotal;
                                $precioUnitario = $detail->amout > 0 ? $subtotal / $detail->amout : 0;
                            @endphp

                            <td class="border px-4 py-2">{{ number_format($precioUnitario, 2) }}</td>
                            <td class="border px-4 py-2">{{ number_format($subtotal, 2) }}</td>

                            @if($index === 0)
                                <td class="border px-4 py-2" rowspan="{{ $sale->details->count() }}">{{ number_format((float) $sale->total, 2) }}</td>
                                <td class="border px-4 py-2" rowspan="{{ $sale->details->count() }}">{{ $sale->pay}}</td>
                                <td class="border px-4 py-2" rowspan="{{ $sale->details->count() }}">
                                    {{ \Carbon\Carbon::parse($sale->created_at)->format('d/m/Y H:i') }}
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
