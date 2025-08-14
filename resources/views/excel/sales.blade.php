<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Total</th>
            <th>Detalles</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sales as $s)
        <tr>
            <td>{{ $s->date }}</td>
            <td>{{ $s->client_name }}</td>
            <td>{{ number_format($s->total, 2) }}</td>
            <td>
                @foreach ($s->details as $detail)
                {{ $detail->fertilizer->type ?? '—' }} ({{ $detail->quantity }})<br>
                @endforeach
            </td>
        </tr>
        @endforeach
    </tbody>
</table>