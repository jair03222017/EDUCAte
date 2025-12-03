<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grado;
use Illuminate\Http\Request;

class GradoController extends Controller
{
    public function index()
    {
        $grados = Grado::all();
        return view('admin.grado.index', compact('grados'));
    }

    public function create()
    {
        return view('admin.grado.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'nullable|string|max:255',
        ]);
        Grado::create($request->all());
        return redirect()->route('admin.grados.index')->with('success', 'Grado creado correctamente.');
    }

    public function edit(Grado $grado)
    {
        return view('admin.grado.edit', compact('grado'));
    }

    public function update(Request $request, Grado $grado)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'nullable|string|max:255',
        ]);
        $grado->update($request->all());
        return redirect()->route('admin.grados.index')->with('success', 'Grado actualizado correctamente.');
    }

    public function destroy(Grado $grado)
    {
        $grado->delete();
        return redirect()->route('admin.grados.index')->with('success', 'Grado eliminado correctamente.');
    }
}
