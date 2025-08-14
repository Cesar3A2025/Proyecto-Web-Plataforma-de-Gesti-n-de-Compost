@extends('admin.dashboard')

@section('content')
    <div id="layoutSidenav_content">
        @if (session('success'))
            <p class="alert alert-success">{{ session('success') }}</p>
        @endif

        <!-- Encabezado -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Gestión de Referencias de Usuario</h1>
            <a href="{{ route('user_references.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus-circle fa-sm text-white-50"></i> Nueva Referencia
            </a>
        </div>

        <!-- Tabla de referencias -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Listado de Referencias</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="referencesTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>N°</th>
                                <th>Usuario</th>
                                <th>Teléfono de contacto</th>
                                <th>Redes Sociales</th>
                                <th>QR</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @forelse ($references as $ref)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $ref->user->name ?? '—' }}</td>
                                    <td>{{ $ref->phone ?? '—' }}</td>

                                    <td>
                                        @php
                                            $socials = [];

                                            if ($ref->whatsapp_link) {
                                                $socials[] = 'WhatsApp: ' . $ref->whatsapp_link;
                                            }

                                            if ($ref->facebook_link) {
                                                $socials[] = 'Facebook: ' . $ref->facebook_link;
                                            }

                                            if ($ref->instagram_link) {
                                                $socials[] = 'Instagram: ' . $ref->instagram_link;
                                            }

                                            if ($ref->tiktok_link) {
                                                $socials[] = 'TikTok: ' . $ref->tiktok_link;
                                            }
                                        @endphp

                                        {!! implode('<br>', $socials) ?: '—' !!}
                                    </td>



                                    <td>
                                        @if ($ref->qr_image)
                                            <a href="{{ asset('storage/' . $ref->qr_image) }}" target="_blank"
                                                style="color: red; text-decoration: underline;">
                                                Ver
                                                imagen
                                            </a>
                                        @else
                                            Sin imagen
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('user_references.edit', $ref->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay referencias registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $references->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
