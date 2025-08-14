@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Planes Eliminados</h1>
            <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al listado
            </a>
        </div>

        <!-- Tabla de Planes -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Lista de Planes Inactivos</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="planesTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nro</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Duración</th>
                                <th>Precio</th>
                                <th>Publicaciones</th>
                                <th>Estado</th>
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
                                    <td>{{ $plan->duration }} días</td>
                                    <td>Bs {{ number_format($plan->cost, 2) }}</td>
                                    <td>{{ $plan->post_limit ?? '∞' }}</td>
                                    <td><span class="text-danger">Inactivo</span></td>
                                    <td>
                                        <!-- Reactivar plan -->
                                        <form action="{{ route('plans.activate', $plan->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('¿Reactivar este plan?')">
                                                <i class="fas fa-trash-restore-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay planes inactivos.</td>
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
