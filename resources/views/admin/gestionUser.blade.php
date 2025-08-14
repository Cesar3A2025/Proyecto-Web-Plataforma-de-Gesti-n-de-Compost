@extends('admin.dashboard')

@section('content')
 <div id="layoutSidenav_content">
            
    <!-- Encabezado -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gestión de Usuarios</h1>
        <button id="addUserBtn" class="btn btn-primary shadow-sm">
            <a href="{{ route('admins.create') }}"><i class="fas fa-plus-circle fa-sm text-white-50"></i> Nuevo Usuario</a>
        </button>
    </div>
     @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    

    <!-- Tabla de Usuarios -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Usuarios</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="usersTable" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Tipo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                      @php $i = 1 @endphp
                        @foreach($user1 as $user)
                            <tr>
                                <td>{{ $i++ }}</td> <!-- Contador incremental -->
                                <td>{{ $user->name }} @php" "@endphp {{ $user->firstLastNamename }}@php" "@endphp {{ $user->secondLastNamename }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @switch($user->role)
                                        @case('admin')
                                            <span class="">Administrador</span>
                                            @break
                                        @case('user')
                                            <span class="">Usuario</span>
                                            @break
                                        @case('client')
                                            <span class="">Cliente</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-circle btn-warning edit-user">
                                       <a href="{{ route('admins.edit', $user) }}"><i class="fas fa-edit"></i></a> 
                                    </button>
                                    <form action="{{ route('admins.destroy', $user) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-circle btn-danger delete-user" 
            onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
        <i class="fas fa-trash"></i>
    </button>
</form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
            
</div>

@endsection

