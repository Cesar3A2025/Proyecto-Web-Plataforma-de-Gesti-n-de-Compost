<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Dashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
   public function datos()
{
    // Obtener el usuario autenticado
    $user = Auth::User();
        
    $data = DB::table('readings')
        ->select(
            'temperature', 'humidity', 'mq135', 'air_quality_status',
            'ammonia', 'co2', 'co', 'benzene', 'alcohol', 'smoke',
            'ds18b20_temp', 'soil_moisture', 'status', 'date', 'time'
        )
        ->where('idUser', $user->id) // 👈 FILTRA por usuario autenticado
        ->orderByDesc('id')          // Ordena por ID descendente (últimos datos)
        ->limit(20)                  // Solo los 20 más recientes
        ->get()
        ->reverse()                  // Los pone en orden cronológico (más antiguo primero)
        ->values();

    return view('user.inicio', [
        'data' => $data,
        'userV' => $user
    ]);
}


public function datosJson()
{
    $user = Auth::User();
    $data = DB::table('readings')
        ->select('temperature', 'humidity', 'mq135', 'air_quality_status',
                'ammonia', 'co2', 'co', 'benzene', 'alcohol', 'smoke',
                'ds18b20_temp', 'soil_moisture', 'status', 'date', 'time')
        ->where('idUser', $user->id) // 👈 Filtro por el ID del usuario autenticado
        ->orderByDesc('id')
        ->limit(20)
        ->get()
        ->reverse()
        ->values();

    return response()->json($data);
}
public function paginacionDatos(Request $request)
{

    $user = Auth::User();
    $limit = 20;

    // Obtiene la página desde la request, default 1
    $page = $request->input('page', 1);

    // Usamos paginate de Laravel, que hace todo el cálculo y offset por nosotros
    $datos = DB::table('readings')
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
        ->where('idUser', $user->id)
        ->orderByDesc('id')
        ->paginate($limit, ['*'], 'page', $page);

    // Retorna la vista con los datos paginados
    return view('user.historial', compact('datos'));
}

}
