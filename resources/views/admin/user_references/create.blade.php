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
                <h6 class="m-0 font-weight-bold">Crear Referencia de Usuario</h6>
                <a href="{{ route('user_references.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('user_references.store') }}" method="POST" enctype="multipart/form-data">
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
                        <!-- Usuario -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="idUser" class="form-label">Usuario *</label>
                                <select name="idUser" id="idUser" class="form-select" required>
                                    <option value="">Seleccionar usuario...</option>
                                    @foreach ($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}">
                                            {{ $usuario->name }} {{ $usuario->firstLastName ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    value="{{ old('phone') }}">
                            </div>

                            <div class="mb-3">
                                <label for="contact_email" class="form-label">Correo de contacto</label>
                                <input type="email" name="contact_email" id="contact_email" class="form-control"
                                    value="{{ old('contact_email') }}">
                            </div>

                            <div class="mb-3">
                                <label for="whatsapp_link" class="form-label">Enlace de WhatsApp</label>
                                <input type="url" name="whatsapp_link" id="whatsapp_link" class="form-control"
                                    value="{{ old('whatsapp_link') }}">
                            </div>

                            <div class="mb-3">
                                <label for="facebook_link" class="form-label">Facebook</label>
                                <input type="url" name="facebook_link" id="facebook_link" class="form-control"
                                    value="{{ old('facebook_link') }}">
                            </div>
                        </div>

                        <!-- Columna derecha -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="instagram_link" class="form-label">Instagram</label>
                                <input type="url" name="instagram_link" id="instagram_link" class="form-control"
                                    value="{{ old('instagram_link') }}">
                            </div>

                            <div class="mb-3">
                                <label for="youtube_link" class="form-label">YouTube</label>
                                <input type="url" name="youtube_link" id="youtube_link" class="form-control"
                                    value="{{ old('youtube_link') }}">
                            </div>

                            <div class="mb-3">
                                <label for="tiktok_link" class="form-label">TikTok</label>
                                <input type="url" name="tiktok_link" id="tiktok_link" class="form-control"
                                    value="{{ old('tiktok_link') }}">
                            </div>

                            <div class="mb-3">
                                <label for="qr_image" class="form-label">Código QR</label>
                                <input type="file" name="qr_image" id="qr_image" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Referencia
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
