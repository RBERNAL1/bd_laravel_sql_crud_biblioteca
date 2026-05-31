<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">
            Lista de Usuarios
        </h1>

        <a href="{{ route('usuarios.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-700">
            Registrar Nuevo Usuario
        </a>

        <form action="{{ route('usuarios.index') }}" method="GET" class="my-6 flex gap-2">
            <input
                type="search"
                name="buscar"
                value="{{ request('buscar') }}"
                class="border p-2 rounded"
                placeholder="Buscar por nombre o email..."
            >
            <input type="submit" value="Buscar" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700">
        </form>

        <div class="overflow-x-auto mb-6">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-800 text-white">
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Nombre</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Estado</th>
                        <th class="px-4 py-3 text-left">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="px-4 py-3">{{ $usuario->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $usuario->name }}</td>
                            <td class="px-4 py-3">{{ $usuario->email }}</td>
                            <td class="px-4 py-3">
                                @if($usuario->estado)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                        Activo
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                                        Inactivo
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('usuarios.edit', $usuario->id) }}" class="inline-block bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">
                                        Editar
                                    </a>

                                    <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST">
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
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
