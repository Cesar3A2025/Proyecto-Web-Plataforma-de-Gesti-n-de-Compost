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
                <h6 class="m-0 font-weight-bold">Crear Nuevo Producto</h6>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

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
                                <label for="idUser" class="form-label">Asignar a Usuario *</label>
                                <select name="idUser" id="idUser" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    @foreach ($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}">
                                            {{ $usuario->name }} {{ $usuario->firstLastName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label">Título *</label>
                                <input type="text" name="title" id="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Descripción *</label>
                                <textarea name="description" id="description" class="form-control" rows="4" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label">Tipo de abono *</label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="abono_organico">Orgánico</option>
                                    <option value="composta">Composta</option>
                                    <option value="humus">Humus</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>
                        </div>

                        <!-- Columna derecha -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Cantidad (kg) *</label>
                                <input type="number" step="0.01" name="amount" id="amount" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Precio (Bs) *</label>
                                <input type="number" step="0.01" name="price" id="price" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Imagen del producto</label>
                                <input type="file" name="image" id="image" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="link_google_maps" class="form-label">Enlace de Google Maps *</label>
                                <input type="url" name="link_google_maps" id="link_google_maps" class="form-control"
                                    required placeholder="https://www.google.com/maps/place/...">
                                <div class="form-text">Ejemplo: https://www.google.com/maps/place/Algo/@-17.38,-66.15,15z
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Dirección *</label>
                                <textarea name="address" id="address" class="form-control" rows="2" required></textarea>
                            </div>

                            <!-- Campos ocultos para lat/lng -->
                            <input type="hidden" name="latitud" id="latitud">
                            <input type="hidden" name="longitud" id="longitud">
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
