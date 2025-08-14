@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Planes de Usuarios</h1>
        </div>

        <!-- Tabla de planes asignados -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Listado de Planes Asignados</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="userPlansTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>N°</th>
                                <th>Usuario</th>
                                <th>Plan Actual</th>
                                <th>Estado</th>
                                <th>Inicio</th>
                                <th>Vencimiento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @forelse ($userPlans as $plan)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $plan->user->name ?? '—' }}</td>
                                    <td>{{ $plan->plan->name ?? '—' }}</td>
                                    <td>
                                        @if ($plan->active)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>{{ $plan->started_at ? date('d/m/Y', strtotime($plan->started_at)) : '—' }}</td>
                                    <td>{{ $plan->expires_at ? date('d/m/Y', strtotime($plan->expires_at)) : '—' }}</td>

                                    <td>
                                        <a href="{{ route('user_plans.edit', $plan->id) }}" class="btn btn-sm btn-primary"
                                            title="Editar Plan">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No hay planes asignados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $userPlans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
