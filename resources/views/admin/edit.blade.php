@extends('admin.dashboard')

@section('content')
 <div id="layoutSidenav_content">
    <!-- Listado de Usuarios -->

    <!-- Ventana de Edición (siempre visible) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Editar Usuario</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admins.update', $user) }}" method="POST">
        @csrf @method('PUT')
                <input type="hidden" id="edit_user_id" name="id" value="{{ $user->id ?? '' }}">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="edit_name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit_name" name="name" 
                               value="{{ $user->name ?? '' }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email"
                               value="{{ $user->email ?? '' }}" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="edit_role" class="form-label">Rol</label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="admin" {{ ($user->role ?? '') == 'admin' ? 'selected' : '' }}>Administrador</option>
                            <option value="user" {{ ($user->role ?? '') == 'user' ? 'selected' : '' }}>Usuario</option>
                            <option value="client" {{ ($user->role ?? '') == 'client' ? 'selected' : '' }}>Cliente</option>
                        </select>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection