<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Libros</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">
            Lista de Libros
        </h1>

        <a href="{{ route('libros.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
            Registrar Nuevo Libro
        </a>

        <form action="{{ route('libros.index') }}" method="GET" class="my-6 flex gap-2">
            <input
                type="search"
                name="buscar"
                value="{{ request('buscar') }}"
                class="border p-2 rounded"
                placeholder="Buscar..."
            >
            <input type="submit" value="Buscar" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">
        </form>

        <div class="overflow-x-auto mb-6">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-800 text-white">
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Título</th>
                        <th class="px-4 py-3 text-left">Cant. pág.</th>
                        <th class="px-4 py-3 text-left">Gestión</th>
                        <th class="px-4 py-3 text-left">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($libros as $lib)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="px-4 py-3">{{ $lib->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $lib->titulo }}</td>
                            <td class="px-4 py-3">{{ $lib->cant_pagina }}</td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
                                    {{ $lib->gestion }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('libros.edit', $lib->id) }}" class="inline-block bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                        Editar
                                    </a>

                                    <form action="{{ route('libros.destroy', $lib->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-500">
                                No se encontraron libros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
