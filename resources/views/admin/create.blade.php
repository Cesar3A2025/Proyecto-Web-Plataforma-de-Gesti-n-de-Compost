@extends('admin.dashboard')

@section('content')
         <div id="layoutSidenav_content">
    <!-- Ventana de Creación de Usuario -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Crear Nuevo Usuario</h6>
            <a href="{{ route('gU') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al listado
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('admins.store') }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Primera columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre(s) *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="firstLastName" class="form-label">Primer Apellido *</label>
                            <input type="text" class="form-control" id="firstLastName" name="firstLastName" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="secondLastName" class="form-label">Segundo Apellido</label>
                            <input type="text" class="form-control" id="secondLastName" name="secondLastName">
                        </div>
                    </div>
                    
                    <!-- Segunda columna -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="username" class="form-label">Nombre de Usuario *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="form-text">Mínimo 8 caracteres</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Rol *</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Seleccionar rol...</option>
                                <option value="admin">Administrador</option>
                                <option value="user">Usuario</option>
                                <option value="client">Cliente</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

