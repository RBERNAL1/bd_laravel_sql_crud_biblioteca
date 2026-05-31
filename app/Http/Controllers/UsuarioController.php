<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        if ($request->buscar) {
            $usuarios = DB::select(
                'SELECT * FROM usuarios WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC',
                ['%' . $request->buscar . '%', '%' . $request->buscar . '%']
            );
        } else {
            $usuarios = DB::select('SELECT * FROM usuarios ORDER BY id DESC');
        }

        return view('usuarios.lista', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.nuevo');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6',
            'estado' => 'required|boolean',
        ]);

        DB::insert(
            'INSERT INTO usuarios (name, email, password, estado) VALUES (?, ?, ?, ?)',
            [$request->name, $request->email, Hash::make($request->password), $request->estado]
        );

        return redirect('/usuarios');
    }

    public function edit(string $id)
    {
        $usuario = DB::select('SELECT * FROM usuarios WHERE id = ?', [$id]);

        if (empty($usuario)) {
            abort(404);
        }

        return view('usuarios.editar', compact('usuario'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6',
            'estado' => 'required|boolean',
        ]);

        if ($request->password) {
            DB::update(
                'UPDATE usuarios SET name = ?, email = ?, password = ?, estado = ? WHERE id = ?',
                [$request->name, $request->email, Hash::make($request->password), $request->estado, $id]
            );
        } else {
            DB::update(
                'UPDATE usuarios SET name = ?, email = ?, estado = ? WHERE id = ?',
                [$request->name, $request->email, $request->estado, $id]
            );
        }

        return redirect('/usuarios');
    }

    public function destroy(string $id)
    {
        DB::delete('DELETE FROM usuarios WHERE id = ?', [$id]);

        return redirect('/usuarios');
    }
}
