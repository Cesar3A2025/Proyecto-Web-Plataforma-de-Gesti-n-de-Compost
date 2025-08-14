@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Mensajes de Contacto</h1>
            <a href="{{ route('contacts.delete') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-trash-restore-alt fa-sm text-white-50"></i> Ver Mensajes Archivados
            </a>
        </div>

        <!-- Tabla de Mensajes -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Listado de Mensajes Recibidos</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="messagesTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nro</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Asunto</th>
                                <th>Mensaje</th>
                                <th>Estado</th>
                                <th>Fecha de Envío</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @forelse ($messages as $message)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $message->full_name }}</td>
                                    <td>{{ $message->email }}</td>
                                    <td>{{ $message->subject }}</td>
                                    <td>{{ Str::limit($message->message, 60, '...') }}</td>
                                    <td>
                                        @switch($message->state)
                                            @case(0)
                                                <span class="badge bg-secondary">Recepcionado</span>
                                            @break

                                            @case(1)
                                                <span class="badge bg-warning text-dark">Pendiente</span>
                                            @break

                                            @default
                                                <span class="badge bg-dark">Desconocido</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('contacts.edit', $message->id) }}" class="btn btn-sm btn-warning"
                                            title="Actualizar estado">
                                            <i class="fas fa-edit"></i> Actualizar estado
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No hay mensajes disponibles.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="mt-3">
                            {{ $messages->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
