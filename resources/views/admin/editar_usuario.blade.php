<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Sistema Solar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans flex items-center justify-center min-h-screen p-4">

    <div class="bg-gray-800 border border-gray-700 p-8 rounded-xl shadow-lg w-full max-w-md">
        <h3 class="text-xl font-bold text-orange-400 mb-2">Editar Operador / Usuario</h3>
        <p class="text-xs text-gray-400 mb-6">Modifica los privilegios, accesos y credenciales del personal.</p>

        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 p-3 rounded-lg mb-4 text-xs space-y-1">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nombre Completo</label>
                <input type="text" name="name" value="{{ $usuario->name }}" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Correo Electrónico</label>
                <input type="email" name="email" value="{{ $usuario->email }}" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Rol de Acceso</label>
                <select name="rol" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                    <option value="Administrador" {{ $usuario->rol == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                    <option value="Invitado" {{ $usuario->rol == 'Invitado' ? 'selected' : '' }}>Invitado</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nueva Contraseña (Opcional)</label>
                <input type="password" name="password" placeholder="Dejar en blanco para mantener la actual" class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white text-sm focus:ring-1 focus:ring-orange-500 outline-none">
            </div>

            <div class="flex gap-2 pt-2">
                <a href="{{ route('usuarios.index') }}" class="w-1/2 bg-gray-700 hover:bg-gray-600 text-center text-white font-bold py-2 rounded transition text-sm flex items-center justify-center">
                    Cancelar
                </a>
                <button type="submit" class="w-1/2 bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 rounded transition text-sm">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>

</body>
</html>