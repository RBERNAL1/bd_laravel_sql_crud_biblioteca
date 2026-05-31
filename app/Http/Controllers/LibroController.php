<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // listar
        if ($request->buscar) {
            $libros = DB::select(
            'select * from libros where titulo LIKE ? order by id DESC',
            ['%' . $request->buscar . '%']
        );
        } else {
            $libros = DB::select('select * from libros order by id DESC');
    }

    return view('libros.lista', compact('libros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // crear
        return view('libros.nuevo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // guardar
        $request->validate([
        'titulo' => 'required|string|max:255',
        'cant_pagina' => 'required|integer|min:1',
        'gestion' => 'required|integer|min:1',
    ]);

    DB::insert(
        'INSERT INTO libros (titulo, cant_pagina, gestion) VALUES (?, ?, ?)',
        [$request->titulo, $request->cant_pagina, $request->gestion]
    );

    return redirect('/libros');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // mostrar
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // editar
        $libro = DB::select('SELECT * FROM libros WHERE id = ?', [$id]);

        if (empty($libro)) {
            abort(404);
        }

        return view("libros.editar", compact("libro"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // modificar
        $request->validate([
            'titulo' => 'required|string|max:255',
            'cant_pagina' => 'required|integer|min:1',
            'gestion' => 'required|integer|min:1',
        ]);

        DB::update(
            'UPDATE libros SET titulo = ?, cant_pagina = ?, gestion = ? WHERE id = ?',
            [$request->titulo, $request->cant_pagina, $request->gestion, $id]
        );

        return redirect('/libros');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // eliminar
        DB::delete('DELETE FROM libros WHERE id = ?', [$id]);

        return redirect('/libros');
    }
}
