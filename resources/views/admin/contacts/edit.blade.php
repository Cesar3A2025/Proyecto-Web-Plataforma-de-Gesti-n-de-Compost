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
                <h6 class="m-0 font-weight-bold">Editar Estado del Mensaje</h6>
                <a href="{{ route('contacts.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('contacts.update', $message->id) }}" method="POST">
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

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre completo:</label>
                            <div class="form-control-plaintext">{{ $message->full_name }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email:</label>
                            <div class="form-control-plaintext">{{ $message->email }}</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asunto:</label>
                        <div class="form-control-plaintext">{{ $message->subject }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mensaje:</label>
                        <div class="form-control-plaintext text-muted">{{ $message->message }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="state" class="form-label">Estado *</label>
                        <select class="form-select" id="state" name="state" required>
                            <option value="">Seleccionar estado...</option>
                            <option value="0" {{ old('state', $message->state) == 0 ? 'selected' : '' }}>Recepcionado
                            </option>
                            <option value="1" {{ old('state', $message->state) == 1 ? 'selected' : '' }}>Pendiente
                            </option>
                        </select>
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
