<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Archivos del Lote</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans flex items-center justify-center min-h-screen p-4">

    <div class="bg-gray-800 border border-gray-700 p-8 rounded-xl shadow-lg max-w-md w-full">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-orange-400">📁 Actualizar Archivos de Muestra</h2>
            <p class="text-xs text-gray-400 mt-1">Lote seleccionado: <strong class="text-white">{{ $fruta->nombre }}</strong></p>
        </div>

        <form action="{{ route('frutas.archivos.update', $fruta->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-2 opacity-50">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1">Temp. Regulada (°C)</label>
                    <input type="text" value="{{ $fruta->temperatura }}°C" disabled class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-sm text-gray-300 outline-none cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1">Tiempo Estimado</label>
                    <input type="text" value="{{ $fruta->tiempo }} hrs" disabled class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-sm text-gray-300 outline-none cursor-not-allowed">
                </div>
            </div>

            <hr class="border-gray-700 my-2">

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nueva Fotografía Ilustrativa</label>
                <input type="file" name="imagen" accept="image/*" class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer focus:ring-1 focus:ring-blue-500 outline-none">
                <p class="text-[10px] text-gray-500 mt-1">Formatos admitidos: JPEG, PNG, JPG o WEBP (Máx. 10MB)</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Ficha Técnica Oficial (PDF)</label>
                <input type="file" name="ficha_pdf" accept="application/pdf" class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer focus:ring-1 focus:ring-blue-500 outline-none">
                <p class="text-[10px] text-gray-500 mt-1">Formatos admitidos: Solo documentos PDF oficiales (Máx. 20MB)</p>
            </div>

            <div class="flex gap-2 pt-2">
                <a href="{{ route('dashboard') }}" class="w-1/3 bg-gray-700 hover:bg-gray-600 text-center text-white font-semibold py-2 rounded text-sm transition flex items-center justify-center">
                    Cancelar
                </a>
                <button type="submit" class="w-2/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-sm transition">
                    Guardar Archivos
                </button>
            </div>
        </form>
    </div>

</body>
</html>