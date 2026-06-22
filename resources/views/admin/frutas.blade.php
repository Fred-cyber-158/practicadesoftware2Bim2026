<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Deshidratador</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans flex h-screen overflow-hidden">

    <div class="w-64 bg-gray-800 border-r border-gray-700 flex flex-col justify-between md:flex">
        <div class="p-6">
            <h1 class="text-xl font-bold text-orange-500 flex items-center gap-2">Sistema de Deshidratación Solar</h1>
            <p class="text-xs text-gray-400 mt-1">Usuario: <strong>{{ auth()->user()->name }}</strong></p>
            <span class="text-xs bg-orange-600/20 text-orange-400 px-2 py-0.5 rounded border border-orange-500/30">{{ auth()->user()->rol }}</span>
            
            <nav class="mt-8 space-y-2">
                <a href="{{ route('dashboard') }}" class="block bg-orange-600 text-white p-3 rounded-lg font-medium">📋 Lotes de Fruta</a>
                
                @if(auth()->user()->rol == 'Administrador')
                    <a href="{{ route('usuarios.index') }}" class="block text-gray-300 hover:bg-gray-700 p-3 rounded-lg font-medium transition">👥 Usuarios</a>
                @endif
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
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-700 pb-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-white">Monitoreo de Sistema de Deshidratación Solar</h2>
                <p class="text-sm text-gray-400">Gestión integrada con control de accesos de roles</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('frutas.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm transition">📄 Exportar PDF</a>

                <a href="{{ route('frutas.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded text-sm transition cursor-pointer">
                    🟢 Exportar Excel (.xls)
                </a>
            </div>
        </div>

        @if(session('exito'))
            <div class="bg-emerald-500 text-white p-3 rounded mb-4 font-bold text-sm">
                ✅ {{ session('exito') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-gray-800 border border-gray-700 p-6 rounded-xl shadow">
                <h3 class="text-lg font-bold text-orange-400 mb-4">Ingreso de Nuevo Lote</h3>
                @if(auth()->user()->rol == 'Administrador')
                    <form action="{{ route('frutas.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Nombre Fruta</label>
                            <input type="text" name="nombre" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Temp. (°C)</label>
                                <input type="number" name="temperatura" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Tiempo (Hrs)</label>
                                <input type="number" name="tiempo" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Fotografía Ilustrativa</label>
                            <input type="file" name="imagen" accept="image/*" required class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Ficha Técnica (PDF)</label>
                            <input type="file" name="ficha_pdf" accept="application/pdf" class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer">
                        </div>
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 rounded transition">Registrar Lote</button>
                    </form>
                @else
                    <div class="p-6 bg-gray-900/50 border border-dashed border-gray-700 rounded text-center text-sm text-gray-400">
                        🔒 Tu rol de <strong>Invitado</strong> no tiene permisos para dar de alta registros en el sistema.
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2 bg-gray-800 border border-gray-700 rounded-xl overflow-hidden shadow">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-700/50 text-gray-300 text-sm">
                                <th class="p-4">Muestra</th>
                                <th class="p-4">Datos</th>
                                <th class="p-4">Estado / Docs</th>
                                <th class="p-4 text-center">Acciones del Sistema</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 text-sm">
                            @forelse($frutas as $f)
                                <tr class="{{ $f->trashed() ? 'bg-red-950/20 opacity-60' : 'hover:bg-gray-700/30' }}">
                                    <td class="p-4">
                                        @if($f->imagen)
                                            <img src="{{ asset('storage/' . $f->imagen) }}" class="w-16 h-16 object-cover rounded border border-gray-600">
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="font-bold text-white text-base">{{ $f->nombre }}</div>
                                        <div class="text-xs text-gray-400 mt-0.5">Temp: {{ $f->temperatura }}°C | Tiempo: {{ $f->tiempo }} hrs</div>
                                    </td>
                                    <td class="p-4">
                                        @if($f->trashed())
                                            <span class="bg-red-500/20 text-red-400 px-2 py-0.5 text-xs rounded border border-red-500/30 font-medium">Baja Lógica</span>
                                        @else
                                            <span class="bg-emerald-500/20 text-emerald-400 px-2 py-0.5 text-xs rounded border border-emerald-500/30 font-medium">Activo</span>
                                        @endif
                                        <div class="mt-1">
                                            @if($f->ficha_pdf)
                                                <a href="{{ asset('storage/' . $f->ficha_pdf) }}" target="_blank" class="text-xs text-cyan-400 underline hover:text-cyan-300">📄 Ver Ficha PDF</a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4 text-center">
                                        @if(auth()->user()->rol == 'Administrador')
                                            <div class="flex justify-center items-center gap-1">
                                                @if(!$f->trashed())
                                                    <a href="{{ route('frutas.edit', $f->id) }}" class="bg-blue-600 hover:bg-blue-700 text-xs text-white px-2 py-1 rounded transition font-medium">
                                                        Editar
                                                    </a>
                                                    <form action="{{ route('frutas.soft', $f->id) }}" method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-xs text-white px-2 py-1 rounded transition">Eliminar</button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('frutas.restore', $f->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-xs text-white px-2 py-1 rounded transition">Restaurar</button>
                                                    </form>
                                                    <form action="{{ route('frutas.hard', $f->id) }}" method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-xs text-white px-2 py-1 rounded transition">Suprimir</button>
                                                    </form>
                                                @endif
                                            </div>
                                        @else
                                            <div class="flex justify-center">
                                                <a href="{{ route('frutas.archivos.edit', $f->id) }}" class="bg-blue-600 hover:bg-blue-700 text-xs text-white px-3 py-1.5 rounded transition font-medium shadow-sm inline-flex items-center gap-1">
                                                    📁 Subir Archivos
                                                </a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-8 text-center text-gray-500">No hay registros cargados en el sistema solar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>