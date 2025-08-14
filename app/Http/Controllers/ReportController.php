<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Exports\SalesExport;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ReadingsExport;
use Maatwebsite\Excel\Facades\Excel;


use ReflectionFunctionAbstract;

class ReportController extends Controller
{
    public function lecturas()
    {
        $user = Auth::user();

        // Obtener todos los registros del usuario autenticado, ordenados por fecha y hora descendente
        $lecturas = Dashboard::where('idUser', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(50); // Puedes ajustar la paginación si deseas más o menos resultados por página

        return view('user.report.readings', [
            'lecturas' => $lecturas,
            'user' => $user
        ]);
    }

    public function filter(Request $request)
    {
        $user = Auth::user();
        $rango = $request->query('rango'); // dia, semana, mes

        $query = Dashboard::where('idUser', $user->id);

        // Aplicar filtro de fecha según rango
        if ($rango === 'dia') {
            $query->whereDate('date', Carbon::today());
        } elseif ($rango === 'semana') {
            $query->whereDate('date', '>=', Carbon::now()->subDays(7));
        } elseif ($rango === 'mes') {
            $query->whereDate('date', '>=', Carbon::now()->subDays(30));
        }

        // Obtener todos los resultados para el rango
        $todos = $query->orderBy('date')->orderBy('time')->get();

        // Aplicar muestreo manual
        $intervalo = match ($rango) {
            'dia' => 60,
            'semana' => 420,
            'mes' => 1680,
            default => 1 // sin filtro
        };

        // Muestreo: seleccionar cada N-ésimo dato
        $lecturas = $todos->filter(function ($item, $index) use ($intervalo) {
            return $index % $intervalo === 0;
        })->values();

        return view('user.report.readings', compact('lecturas'));
    }

    public function sales(Request $request)
    {
        $user = Auth::user();
        $tipo = $request->query('tipo');  // filtro tipo: composta, humus, abono_organico, null
        $rango = $request->query('rango'); // filtro rango: dia, semana, mes, ano, null

        $ventas = Sale::with([
            'details.fertilizer',
            'client',
            'user',
            'updatedBy'
        ])->where('idUser', $user->id);

        // Filtro por rango de fechas
        if ($rango) {
            if ($rango === 'dia') {
                $ventas->whereDate('created_at', Carbon::today());
            } elseif ($rango === 'semana') {
                $ventas->whereDate('created_at', '>=', Carbon::now()->subDays(7));
            } elseif ($rango === 'mes') {
                $ventas->whereDate('created_at', '>=', Carbon::now()->subDays(30));
            } elseif ($rango === 'ano') {
                $ventas->whereYear('created_at', Carbon::now()->year);
            }
        }

        // Filtro por tipo de producto
        if ($tipo) {
            $ventas->whereHas('details.fertilizer', function ($query) use ($tipo) {
                $query->where('type', $tipo);
            });
        }

        $ventas = $ventas->orderByDesc('id')->paginate(20)->withQueryString();

        return view('user.report.sales', compact('ventas'));
    }

    public function exportPDF(Request $request)
    {
        $idUser = $request->query('idUser');

        $readings = DB::table('readings')
            ->select(
                'temperature',
                'humidity',
                'mq135',
                'air_quality_status',
                'ds18b20_temp',
                'soil_moisture',
                'date',
                'time'
            )
            ->where('idUser', $idUser)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $pdf = PDF::loadView('pdf.readings', ['readings' => $readings]);
        return $pdf->download('lecturas_compostaje.pdf');
    }

    public function exportXLSX(Request $request)
    {
        $idUser = $request->query('idUser');

        $readings = DB::table('readings')
            ->select(
                'temperature',
                'humidity',
                'mq135',
                'air_quality_status',
                'ds18b20_temp',
                'soil_moisture',
                'date',
                'time'
            )
            ->where('idUser', $idUser)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return Excel::download(new ReadingsExport($readings), 'lecturas_compostaje.xlsx');
    }

    public function exportSalesPDF(Request $request)
    {
        $idUser = $request->query('idUser');

        $sales = Sale::with(['client', 'details.fertilizer'])
            ->where('idUser', $idUser)
            ->orderByDesc('date')
            ->limit(10)
            ->get()
            ->map(function ($sale) {
                return (object)[
                    'date' => $sale->date,
                    'client_name' => $sale->client->name ?? '—',
                    'total' => $sale->total,
                    'details' => $sale->details
                ];
            });

        $pdf = Pdf::loadView('pdf.sales', ['sales' => $sales]);
        return $pdf->download('ventas_compostaje.pdf');
    }

    public function exportSalesXLSX(Request $request)
    {
        $idUser = $request->query('idUser');

        $sales = Sale::with(['client', 'details.fertilizer'])
            ->where('idUser', $idUser)
            ->orderByDesc('date')
            ->limit(10)
            ->get()
            ->map(function ($sale) {
                return (object)[
                    'date' => $sale->date,
                    'client_name' => $sale->client->name ?? '—',
                    'total' => $sale->total,
                    'details' => $sale->details
                ];
            });

        return Excel::download(new SalesExport($sales), 'ventas_compostaje.xlsx');
    }
}
