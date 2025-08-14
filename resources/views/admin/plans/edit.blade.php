@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="alert alert-danger">{{ session('error') }}</p>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary text-white">
                <h6 class="m-0 font-weight-bold">Editar Plan</h6>
                <a href="{{ route('plans.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('plans.update', $plan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Columna izquierda -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre del Plan *</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $plan->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $plan->description) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="duration" class="form-label">Duración (días) *</label>
                                <input type="number" class="form-control" id="duration" name="duration" min="1"
                                    value="{{ old('duration', $plan->duration) }}" required>
                            </div>
                        </div>

                        <!-- Columna derecha -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="cost" class="form-label">Costo (Bs) *</label>
                                <input type="number" class="form-control" id="cost" name="cost" step="0.01"
                                    min="0" value="{{ old('cost', $plan->cost) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="post_limit" class="form-label">Límite de publicaciones</label>
                                <input type="number" class="form-control" id="post_limit" name="post_limit" min="0"
                                    value="{{ old('post_limit', $plan->post_limit) }}">
                                <div class="form-text">Déjalo vacío o en 0 para ilimitado</div>
                            </div>

                            <div class="mb-3">
                                <label for="state" class="form-label">Estado *</label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="">Seleccionar estado...</option>
                                    <option value="1" {{ old('state', $plan->state) == 1 ? 'selected' : '' }}>Activo
                                    </option>
                                    <option value="0" {{ old('state', $plan->state) == 0 ? 'selected' : '' }}>Inactivo
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
