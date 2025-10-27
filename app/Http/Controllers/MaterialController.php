<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    // Mostrar todos los materiales
    public function index()
    {
        // Cambiamos all() por paginate() para usar $materiales->links() sin error
        $materiales = Material::orderBy('id', 'desc')->paginate(10);
        return view('materiales.index', compact('materiales'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('materiales.create');
    }

    // Guardar un nuevo material
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'costo_unitario' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Material::create($request->all());

        return redirect()
            ->route('materiales.index')
            ->with('success', '✅ Material creado correctamente.');
    }

    // Mostrar un material individual
    public function show(Material $material)
    {
        return view('materiales.show', compact('material'));
    }

    // Mostrar formulario de edición
    public function edit(Material $material)
    {
        return view('materiales.edit', compact('material'));
    }

    // Actualizar material
    public function update(Request $request, Material $material)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'costo_unitario' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $material->update($request->all());

        return redirect()
            ->route('materiales.index')
            ->with('success', '✅ Material actualizado correctamente.');
    }

    // Eliminar material
    public function destroy(Material $material)
    {
        $material->delete();

        return redirect()
            ->route('materiales.index')
            ->with('success', '🗑️ Material eliminado correctamente.');
    }
}
