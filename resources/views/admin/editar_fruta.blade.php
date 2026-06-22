<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Lote - Deshidratador</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans flex items-center justify-center min-h-screen p-4">

    <div class="bg-gray-800 border border-gray-700 p-8 rounded-xl shadow-lg w-full max-w-md my-8">
        <h3 class="text-xl font-bold text-orange-400 mb-2">Editar Lote de Fruta</h3>
        <p class="text-xs text-gray-400 mb-6">Modifica los parámetros y archivos del deshidratador.</p>


        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500/50 text-red-400 p-3 rounded-lg mb-4 text-xs space-y-1">
                <p class="font-bold">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('frutas.update', $fruta->id) }}" method="POST" ...



        <form action="{{ route('frutas.update', $fruta->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nombre Fruta</label>
                <input type="text" name="nombre" value="{{ $fruta->nombre }}" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Temp. (°C)</label>
                    <input type="number" name="temperatura" value="{{ $fruta->temperatura }}" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Tiempo (Hrs)</label>
                    <input type="number" name="tiempo" value="{{ $fruta->tiempo }}" required class="w-full bg-gray-900 border border-gray-700 rounded p-2 text-white focus:ring-1 focus:ring-orange-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nueva Fotografía (Opcional)</label>
                @if($fruta->imagen)
                    <div class="mb-2 text-xs text-gray-400 flex items-center gap-2">
                        <span>Imagen actual:</span>
                        <img src="{{ asset('storage/' . $fruta->imagen) }}" class="w-10 h-10 object-cover rounded border border-gray-600">
                    </div>
                @endif
                <input type="file" name="imagen" accept="image/*" class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1">Nueva Ficha Técnica PDF (Opcional)</label>
                @if($fruta->ficha_pdf)
                    <div class="mb-2 text-xs text-cyan-400">
                        <a href="{{ asset('storage/' . $fruta->ficha_pdf) }}" target="_blank" class="underline">📄 Ver PDF actual</a>
                    </div>
                @endif
                <input type="file" name="ficha_pdf" accept="application/pdf" class="w-full text-xs text-gray-400 bg-gray-900 border border-gray-700 rounded p-2 cursor-pointer">
            </div>

            <div class="flex gap-2 pt-2">
                <a href="{{ route('dashboard') }}" class="w-1/2 bg-gray-700 hover:bg-gray-600 text-center text-white font-bold py-2 rounded transition text-sm flex items-center justify-center">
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