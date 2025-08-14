@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Productos de Abono</h1>
            <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus-circle fa-sm text-white-50"></i> Nuevo Producto
            </a>
            <a href="{{ route('products.delete') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-trash-restore-alt fa-sm text-white-50"></i> Ver Productos Eliminados
            </a>
        </div>

        <!-- Tabla de Productos -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Listado de Productos Disponibles</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="productosTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nro</th>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Precio</th>
                                <th>Cantidad (kg)</th>
                                <th>Usuario</th>
                                <th>Fecha de Publicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @forelse ($productos as $producto)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $producto->title }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $producto->type)) }}</td>
                                    <td>${{ number_format($producto->price, 2) }}</td>
                                    <td>{{ $producto->amount }}</td>
                                    <td>{{ $producto->user->name }} {{ $producto->user->firstLastName }}</td>
                                    <td>{{ \Carbon\Carbon::parse($producto->created_at)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('products.edit', $producto->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $producto->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE') <!-- ✅ Correcto para destroy -->
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Desactivar este producto?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay productos disponibles.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $productos->links() }} {{-- Paginación --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
