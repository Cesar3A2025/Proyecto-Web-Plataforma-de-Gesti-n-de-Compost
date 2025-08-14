@extends('admin.dashboard')

@section('content')
<div id="layoutSidenav_content" class="p-3">
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-6">
        <h2 class="text-2xl font-semibold text-center text-gray-800 mb-6">Cambiar Contraseña</h2>

        @if(session('success'))
            <div class="mb-4 px-4 py-2 text-green-800 bg-green-100 rounded-md text-center">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="mb-4 px-4 py-2 text-red-800 bg-red-100 rounded-md text-center">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('contrasenia') }}" class="space-y-4">
            @csrf

            <div>
                <label for="currentPassword" class="block text-sm font-medium text-gray-700">Contraseña Actual</label>
                <input type="password" name="Acontra" id="currentPassword" required
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="newPassword" class="block text-sm font-medium text-gray-700">Nueva Contraseña</label>
                <input type="password" name="Ncontra" id="newPassword" required
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label for="confirmPassword" class="block text-sm font-medium text-gray-700">Confirmar Nueva Contraseña</label>
                <input type="password" name="Ccontra" id="confirmPassword" required
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Actualizar Contraseña
            </button>
        </form>
    </div>
</div>
</div>
@endsection
