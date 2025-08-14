<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Íconos opcionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-100 via-green-100 to-lime-50">

    <a href="{{ url('/') }}" class="absolute top-4 left-4 bg-white text-green-700 border border-green-300 px-4 py-2 rounded-lg shadow hover:bg-green-50 transition">
        <i class="fas fa-arrow-left mr-2"></i>Inicio
    </a>
    <div class="w-full max-w-md p-8 bg-white shadow-lg rounded-2xl border border-green-100">
        <h2 class="text-2xl font-bold text-green-700 mb-6 text-center">
            <i class="fas fa-leaf mr-2 text-green-600"></i>Iniciar Sesión
        </h2>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-green-700 font-medium mb-1">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email') }}"
                    class="w-full px-4 py-2 border border-green-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="tucorreo@ejemplo.com"
                    required
                >
            </div>

            <div>
                <label for="password" class="block text-green-700 font-medium mb-1">Contraseña</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="w-full px-4 py-2 border border-green-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="••••••••"
                    required
                >
            </div>

            <button 
                type="submit"
                class="w-full py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all duration-200"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Ingresar
            </button>
        </form>

        <p class="mt-6 text-sm text-center text-green-800">
            ¿Olvidaste tu contraseña? <a href="#" class="text-green-600 hover:underline">Recupérala aquí</a>
        </p>
    </div>

</body>
</html>
