<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Deshidratación Solar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans flex h-screen overflow-hidden">

    <div class="w-64 bg-gray-800 border-r border-gray-700 flex flex-col justify-between md:flex">
        <div class="p-6">
            <h1 class="text-xl font-bold text-orange-500 flex items-center gap-2">Sistema de Deshidratación Solar</h1>
            <p class="text-xs text-gray-400 mt-1">Usuario: <strong>{{ auth()->user()->name }}</strong></p>
            <span class="text-xs bg-orange-600/20 text-orange-400 px-2 py-0.5 rounded border border-orange-500/30">{{ auth()->user()->rol }}</span>
            
            <nav class="mt-8 space-y-2">
                <a href="{{ route('dashboard') }}" class="block text-gray-300 hover:bg-gray-700 p-3 rounded-lg font-medium transition">📋 Lotes de Fruta</a>
                <a href="{{ route('usuarios.index') }}" class="block bg-orange-600 text-white p-3 rounded-lg font-medium">👥 Usuarios</a>
            </nav>
        </div>
        <div class="p-4 border-t border-gray-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-600/80 hover:bg-red-600 text-sm py-2 rounded font-semibold text-white transition">Cerrar Sesión</button>
            </form>
        </div>
    </div>

    <main class="flex-1 overflow-y-auto p-4 md:p-8">
        <div class="border-b border-gray-700 pb-4 mb-6">
            <h2 class="text-2xl font-bold text-white">Control de Personal y Accesos</h2>
            <div class="flex gap-2 mt-3 mb-2">
            <a href="{{ route('usuarios.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-1.5 px-3 rounded text-xs transition cursor-pointer">
                📕 PDF Personal
            </a>
            <a href="{{ route('usuarios.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded text-xs transition cursor-pointer">
                🟢 Excel Personal (.xlsx)
            </a>
        </div>
            <p class="text-sm text-gray-400">Altas, bajas y asignación de privilegios en el sistema</p>
        </div>

        @if(session('exito_usuario'))
            <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-400 p-4 rounded mb-6 text-sm text-center shadow">
                {{ session('exito_usuario') }}
            </div>
        @endif
        @if(session('exito'))
            <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-400 p-4 rounded mb-6 text-sm text-center shadow">
                {{ session('exito') }}
            </div>
        @endif
        @if(session('error_usuario'))
            <div class="bg-red-500/20 border border-red-500 text-red-400 p-4 rounded mb-6 text-sm text-center shadow">
                {{ session('error_usuario') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-gray-800 border border-gray-700 p-6 rounded-xl shadow">
                <h3 class="text-lg font-bold text-orange-400 mb-4">Nuevo Operario</h3>
                <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Nombre Completo</label>
                        <input type="text" name="name" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Correo Electrónico</label>
                        <input type="email" name="email" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Contraseña Temporal</label>
                        <input type="password" name="password" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Rol del Sistema</label>
                        <select name="rol" required class="w-full bg-gray-900 border border-gray-700 rounded                    p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                            <option value="" disabled selected>-- Selecciona un Privilegio --</option>
                            <option value="Administrador">Administrador (Control Total)</option>
                            <option value="Invitado">Personal Invitado (Solo Lectura)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 rounded transition">Dar de Alta</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-gray-800 border border-gray-700 rounded-xl overflow-hidden shadow">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-700/50 text-gray-300 text-sm">
                            <th class="p-4">Usuario</th>
                            <th class="p-4">Correo</th>
                            <th class="p-4">Rol asignado</th>
                            <th class="p-4 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 text-sm">
                        @foreach($usuarios as $user)
                            <tr class="hover:bg-gray-700/30">
                                <td class="p-4 font-bold text-white">{{ $user->name }}</td>
                                <td class="p-4 text-gray-300">{{ $user->email }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded text-xs border {{ $user->rol == 'Administrador' ? 'bg-orange-500/10 text-orange-400 border-orange-500/20' : 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20' }}">
                                        {{ $user->rol }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-center items-center gap-2">
                                        
                                        <a href="{{ route('usuarios.edit', $user->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-xs transition">
                                            Editar
                                        </a>

                                        <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white border border-red-500/30 text-xs px-3 py-1 rounded transition">
                                                Revocar Acceso
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</body>
</html>