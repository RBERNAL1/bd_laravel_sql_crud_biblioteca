<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Libro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">Editar libro</h1>

        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 p-3 text-red-700">
                Revisa los datos ingresados.
            </div>
        @endif

        <form action="{{ route('libros.update', $libro[0]->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-slate-700 mb-1">Ingrese título</label>
                <input
                    type="text"
                    name="titulo"
                    value="{{ old('titulo', $libro[0]->titulo) }}"
                    class="w-full border p-2 rounded"
                    required
                >
                @error('titulo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Cantidad de páginas</label>
                <input
                    type="number"
                    name="cant_pagina"
                    value="{{ old('cant_pagina', $libro[0]->cant_pagina) }}"
                    class="w-full border p-2 rounded"
                    min="1"
                    required
                >
                @error('cant_pagina')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Gestión</label>
                <input
                    type="number"
                    name="gestion"
                    value="{{ old('gestion', $libro[0]->gestion) }}"
                    class="w-full border p-2 rounded"
                    min="1"
                    required
                >
                @error('gestion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <input type="submit" value="Actualizar" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                <a href="{{ route('libros.index') }}" class="bg-slate-200 text-slate-800 px-4 py-2 rounded hover:bg-slate-300">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>
