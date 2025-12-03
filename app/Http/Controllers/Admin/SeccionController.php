<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seccion;
use App\Models\Grado;
use Illuminate\Http\Request;

class SeccionController extends Controller
{
    public function index()
    {
        $seccions = Seccion::with('grado')->get();
        return view('admin.seccion.index', compact('seccions'));
    }

    public function create()
    {
        $grados = Grado::all();
        return view('admin.seccion.create', compact('grados'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'grado_id' => 'nullable|exists:grados,id',
        ]);
        Seccion::create($request->all());
        return redirect()->route('admin.seccions.index')->with('success', 'Sección creada correctamente.');
    }

    public function edit(Seccion $seccion)
    {
        $grados = Grado::all();
        return view('admin.seccion.edit', compact('seccion', 'grados'));
    }

    public function update(Request $request, Seccion $seccion)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'grado_id' => 'nullable|exists:grados,id',
        ]);
        $seccion->update($request->all());
        return redirect()->route('admin.seccions.index')->with('success', 'Sección actualizada correctamente.');
    }

    public function destroy(Seccion $seccion)
    {
        $seccion->delete();
        return redirect()->route('admin.seccions.index')->with('success', 'Sección eliminada correctamente.');
    }
}
