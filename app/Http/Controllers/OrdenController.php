<?php

namespace App\Http\Controllers;

use App\Models\OrdenServicio;
use App\Models\Material;
use App\Models\Usuario;
use Illuminate\Http\Request;

class OrdenController extends Controller
{
    // Listar órdenes
  public function index()
{
    $ordenes = OrdenServicio::with(['tecnico', 'supervisor'])
        ->orderBy('id', 'desc')
        ->paginate(10);

    return view('ordenes.index', compact('ordenes'));
}


    // Mostrar formulario de creación
    public function create()
{
    $tecnicos = Usuario::where('rol', 'tecnico')->get();
    $supervisores = Usuario::where('rol', 'supervisor')->get();
    $materiales = Material::all();

    return view('ordenes.create', compact('tecnicos', 'supervisores', 'materiales'));
}


    // Guardar nueva orden
    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'proyecto' => 'required|string|max:255',
            'tecnico_id' => 'required|exists:usuarios,id', // ✅ usa 'usuarios'
            'supervisor_id' => 'nullable|exists:usuarios,id',
            'estado' => 'required|in:abierta,en proceso,finalizada',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
        ]);

        $orden = OrdenServicio::create($request->all());

        if ($request->has('materiales')) {
            $orden->materiales()->sync($request->input('materiales'));
        }

        return redirect()->route('ordenes.index')->with('success', '✅ Orden de servicio creada correctamente.');
    }

    // Mostrar detalle
    public function show(OrdenServicio $orden)
    {
        return view('ordenes.show', compact('orden'));
    }

    // Formulario de edición
    public function edit(OrdenServicio $orden)
    {
        $tecnicos = Usuario::where('rol', 'tecnico')->get();
        $supervisores = Usuario::where('rol', 'supervisor')->get();
        $materiales = Material::all();

        return view('ordenes.edit', compact('orden', 'tecnicos', 'supervisores', 'materiales'));
    }

    // Actualizar orden
    public function update(Request $request, OrdenServicio $orden)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'proyecto' => 'required|string|max:255',
            'tecnico_id' => 'required|exists:usuarios,id',
            'supervisor_id' => 'nullable|exists:usuarios,id',
            'estado' => 'required|in:abierta,en proceso,finalizada',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date',
        ]);

        $orden->update($request->all());

        if ($request->has('materiales')) {
            $orden->materiales()->sync($request->input('materiales'));
        }

        return redirect()->route('ordenes.index')->with('success', '✅ Orden actualizada correctamente.');
    }

    // Eliminar orden
    public function destroy(OrdenServicio $orden)
    {
        $orden->delete();
        return redirect()->route('ordenes.index')->with('success', '🗑️ Orden eliminada correctamente.');
    }
}
