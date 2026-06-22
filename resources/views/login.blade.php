<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Deshidratación Solar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-950 flex items-center justify-center h-screen px-4">

    <div class="w-full max-w-md bg-gray-900 border border-gray-800 p-8 rounded-2xl shadow-xl">
        
        <!-- Encabezado / Logo ficticio -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-orange-500 tracking-wide">☀️ Sistema de Deshidratador Solar</h1>
            <p class="text-sm text-gray-400 mt-2">Sistema de Deshidratación Solar de fruta Monitoreo y Control</p>
        </div>

        <!-- Alerta de Errores de Credenciales -->
        @if($errors->has('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-3 rounded-lg mb-6 text-sm text-center">
                {{ $errors->first('error') }}
            </div>
        @endif

        <!-- Formulario -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Correo Electrónico</label>
                <input type="email" name="email" required placeholder="ejemplo: admin@solar.com"
                    class="w-full bg-gray-950 border border-gray-800 rounded-lg p-3 text-white placeholder-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none transition text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Contraseña</label>
                <input type="password" name="password" required placeholder="Ingresa tu clave"
                    class="w-full bg-gray-950 border border-gray-800 rounded-lg p-3 text-white placeholder-gray-600 focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none transition text-sm">
            </div>

            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-md shadow-orange-500/10 hover:shadow-orange-500/20 text-sm cursor-pointer">
                    Ingresar al Sistema
                </button>
            </div>
        </form>

        <div class="mt-6 border-t border-gray-800/60 pt-4 text-center">
            <p class="text-xs text-gray-500">Desarrollo Ledezma Rosas Freddy</p>
        </div>
    </div>

</body>
</html>