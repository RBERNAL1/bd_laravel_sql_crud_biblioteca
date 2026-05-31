<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Libro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">Nuevo libro</h1>

        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 p-3 text-red-700">
                Revisa los datos ingresados.
            </div>
        @endif

        <form action="{{ route('libros.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium text-slate-700 mb-1">Ingrese título</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}" class="w-full border p-2 rounded" required>
                @error('titulo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Cantidad de páginas</label>
                <input type="number" name="cant_pagina" value="{{ old('cant_pagina') }}" class="w-full border p-2 rounded" min="1" required>
                @error('cant_pagina')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Gestión</label>
                <input type="number" name="gestion" value="{{ old('gestion') }}" class="w-full border p-2 rounded" min="1" required>
                @error('gestion')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <input type="submit" value="Guardar" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
                <a href="{{ route('libros.index') }}" class="bg-slate-200 text-slate-800 px-4 py-2 rounded hover:bg-slate-300">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>
