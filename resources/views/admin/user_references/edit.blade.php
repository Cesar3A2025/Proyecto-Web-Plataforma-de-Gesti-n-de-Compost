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
                <h6 class="m-0 font-weight-bold">Editar Referencia de Usuario</h6>
                <a href="{{ route('user_references.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('user_references.update', $user_reference->id) }}" method="POST"
                    enctype="multipart/form-data">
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
                        <!-- Usuario (solo visualización) -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Usuario:</label>
                            <div class="form-control-plaintext">
                                {{ $user_reference->user->name }} {{ $user_reference->user->firstLastName ?? '' }}
                            </div>
                        </div>

                        <!-- Teléfono -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Teléfono *</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    value="{{ old('phone', $user_reference->phone) }}">
                            </div>
                        </div>

                        <!-- Email de contacto -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="contact_email" class="form-label">Correo de contacto</label>
                                <input type="email" name="contact_email" id="contact_email" class="form-control"
                                    value="{{ old('contact_email', $user_reference->contact_email) }}">
                            </div>
                        </div>

                        <!-- Enlaces sociales -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="whatsapp_link" class="form-label">WhatsApp</label>
                                <input type="url" name="whatsapp_link" id="whatsapp_link" class="form-control"
                                    value="{{ old('whatsapp_link', $user_reference->whatsapp_link) }}">
                            </div>
                            <div class="mb-3">
                                <label for="facebook_link" class="form-label">Facebook</label>
                                <input type="url" name="facebook_link" id="facebook_link" class="form-control"
                                    value="{{ old('facebook_link', $user_reference->facebook_link) }}">
                            </div>
                            <div class="mb-3">
                                <label for="instagram_link" class="form-label">Instagram</label>
                                <input type="url" name="instagram_link" id="instagram_link" class="form-control"
                                    value="{{ old('instagram_link', $user_reference->instagram_link) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="youtube_link" class="form-label">YouTube</label>
                                <input type="url" name="youtube_link" id="youtube_link" class="form-control"
                                    value="{{ old('youtube_link', $user_reference->youtube_link) }}">
                            </div>
                            <div class="mb-3">
                                <label for="tiktok_link" class="form-label">TikTok</label>
                                <input type="url" name="tiktok_link" id="tiktok_link" class="form-control"
                                    value="{{ old('tiktok_link', $user_reference->tiktok_link) }}">
                            </div>

                            <div class="mb-3">
                                <label for="qr_image" class="form-label">Código QR (opcional)</label>
                                <input type="file" name="qr_image" id="qr_image" class="form-control">
                            </div>

                            @if ($user_reference->qr_image)
                                <div class="mb-3">
                                    <label class="form-label">QR Actual:</label><br>
                                    <img src="{{ asset('storage/' . $user_reference->qr_image) }}" alt="QR actual"
                                        width="100">
                                </div>
                            @endif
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
