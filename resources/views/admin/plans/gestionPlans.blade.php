@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Planes</h1>
            <a href="{{ route('plans.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus-circle fa-sm text-white-50"></i> Nuevo Plan
            </a>
            <a href="{{ route('plans.delete') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-trash-restore-alt fa-sm text-white-50"></i> Ver Planes Eliminados
            </a>
        </div>

        <!-- Tabla de Planes -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Listado de Planes Disponibles</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="planesTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nro</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Duración (días)</th>
                                <th>Precio</th>
                                <th>Límite de Publicaciones</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @forelse ($plans as $plan)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $plan->name }}</td>
                                    <td>{{ Str::limit($plan->description, 50) }}</td>
                                    <td>{{ $plan->duration }}</td>
                                    <td>Bs {{ number_format($plan->cost, 2) }}</td>
                                    <td>{{ $plan->post_limit ?? '∞' }}</td>
                                    <td>
                                        <!-- Editar -->
                                        <a href="{{ route('plans.edit', $plan->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- Eliminar lógico -->
                                        <form action="{{ route('plans.destroy', $plan->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Desactivar este plan?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No hay planes disponibles.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $plans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
