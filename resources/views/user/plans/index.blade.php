@extends('user.dashboard')

@section('title', 'Planes de Suscripción')

@section('content')
<div id="layoutSidenav_content" class="p-6 md:p-10 bg-gradient-to-b from-sky-50 to-white min-h-screen">
    <h1 class="text-4xl font-extrabold text-center mb-14 text-gray-800 tracking-tight">
        🪙 Elige tu Plan
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10 max-w-7xl mx-auto">
        @foreach ($plans as $plan)
            @php
                // Ocultar el plan con ID 1
                if ($plan->id == 1) continue;

                $planName = strtoupper($plan->name);
                $colors = [
                    'FREE' => [
                        'badge' => 'bg-gray-400 text-white',
                        'bg' => 'bg-white',
                        'border' => 'border-gray-300',
                        'button' => 'bg-gray-400 text-white hover:bg-gray-500',
                    ],
                    'BASIC' => [
                        'badge' => 'bg-blue-500 text-white',
                        'bg' => 'bg-gradient-to-br from-blue-50 to-blue-100',
                        'border' => 'border-blue-300',
                        'button' => 'bg-blue-500 text-white hover:bg-blue-600',
                    ],
                    'PREMIUM' => [
                        'badge' => 'bg-yellow-400 text-yellow-900',
                        'bg' => 'bg-gradient-to-br from-yellow-50 to-yellow-100',
                        'border' => 'border-yellow-400 border-2',
                        'button' => 'bg-yellow-400 text-yellow-900 font-semibold hover:bg-yellow-500',
                    ],
                ];
                $style = $colors[$planName] ?? $colors['FREE'];
            @endphp

            <div class="rounded-3xl p-6 shadow-xl plan-card border {{ $style['bg'] }} {{ $style['border'] }} transition-transform duration-300 hover:scale-105 hover:shadow-2xl">
                <div class="mb-4">
                    <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold tracking-wide {{ $style['badge'] }}">
                        {{ $planName }}
                    </span>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">
                    {{ $plan->cost > 0 ? 'Bs ' . number_format($plan->cost, 2) : 'Gratis' }}
                </h2>
                <p class="text-gray-600 mb-4 min-h-[60px]">{{ $plan->description ?? 'Descripción no disponible' }}</p>

                <ul class="text-gray-700 text-sm mb-6 space-y-2">
                    <li>📆 <strong>{{ $plan->duration }}</strong> días de duración</li>
                    <li>📌 <strong>{{ $plan->post_limit }}</strong> publicaciones permitidas</li>

                    @if(strtolower($plan->name) === 'basic')
                        <li>✅ Acceso básico</li>
                    @elseif(strtolower($plan->name) === 'premium')
                        <li>🚀 Prioridad en listados</li>
                        <li>📞 Soporte prioritario</li>
                    @endif
                </ul>

                <a href="{{ route('uplans.comprar', $plan->id) }}"
                   class="{{ $style['button'] }} px-4 py-2 rounded-full inline-block text-center shadow-md hover:shadow-lg transition-all">
                    Seleccionar
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
