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
                <h6 class="m-0 font-weight-bold">Actualizar Plan de Usuario</h6>
                <a href="{{ route('user_plans.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('user_plans.update', $userPlan->id) }}" method="POST">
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
                        <!-- Usuario -->
                        <div class="col-md-12 text-center mb-3">
                            <label class="form-label fw-bold">Usuario:</label>
                            <p class="form-control-plaintext text-center">
                                {{ $userPlan->user->name }} {{ $userPlan->user->firstLastName }}
                            </p>
                        </div>

                        <!-- Selección de plan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="plan_id" class="form-label">Plan asignado</label>
                                <select name="plan_id" id="plan_id" class="form-select" required>
                                    <option value="">Seleccionar plan...</option>
                                    @foreach ($planes as $plan)
                                        <option value="{{ $plan->id }}"
                                            {{ old('plan_id', $userPlan->plan_id) == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->name }} ({{ $plan->cost }} USD, {{ $plan->duration }} días)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Estado activo/inactivo -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="active" class="form-label">Estado del plan</label>
                                <select name="active" id="active" class="form-select" required>
                                    <option value="">Seleccionar estado...</option>
                                    <option value="1" {{ old('active', $userPlan->active) == 1 ? 'selected' : '' }}>
                                        Activo</option>
                                    <option value="0" {{ old('active', $userPlan->active) == 0 ? 'selected' : '' }}>
                                        Inactivo</option>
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
