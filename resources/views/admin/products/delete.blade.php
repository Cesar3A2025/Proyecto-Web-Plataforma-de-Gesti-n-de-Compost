@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Productos Eliminados</h1>

            <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al listado
            </a>
        </div>

        <!-- Tabla de Productos -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Lista de Productos Inactivos</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="productosTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nro</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Precio (Bs)</th>
                                <th>Usuario</th>
                                <th>Estado</th>
                                <th>Fecha Publicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @forelse ($productos as $producto)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $producto->title }}</td>
                                    <td>{{ ucfirst($producto->type) }}</td>
                                    <td>{{ number_format($producto->price, 2) }}</td>
                                    <td>{{ $producto->user->name ?? 'No asignado' }}</td>
                                    <td><span class="badge bg-danger">Inactivo</span></td>
                                    <td>{{ \Carbon\Carbon::parse($producto->created_at)->format('d/m/Y') }}</td>
                                    <td>
                                        <form action="{{ route('products.activate', $producto->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success"
                                                onclick="return confirm('¿Reactivar este producto?')">
                                                <i class="fas fa-trash-restore-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay productos inactivos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
