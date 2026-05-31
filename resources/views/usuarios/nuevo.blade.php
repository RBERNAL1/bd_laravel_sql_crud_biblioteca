<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-8">

    <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6">Nuevo usuario</h1>

        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 p-3 text-red-700">
                Revisa los datos ingresados.
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium text-slate-700 mb-1">Nombre</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2 rounded" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border p-2 rounded" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full border p-2 rounded" required>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Estado</label>
                <select name="estado" class="w-full border p-2 rounded" required>
                    <option value="1" @selected(old('estado', '1') == '1')>Activo</option>
                    <option value="0" @selected(old('estado') == '0')>Inactivo</option>
                </select>
                @error('estado')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-2">
                <input type="submit" value="Guardar" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
                <a href="{{ route('usuarios.index') }}" class="bg-slate-200 text-slate-800 px-4 py-2 rounded hover:bg-slate-300">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>
