<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Usuario;
use App\Models\OrdenServicio;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        $asistencias = Asistencia::with(['usuario', 'orden'])
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('asistencias.index', compact('asistencias'));
    }

    public function create()
    {
        $tecnicos = Usuario::where('rol', 'tecnico')->get();
        $ordenes = OrdenServicio::all();
        return view('asistencias.create', compact('tecnicos', 'ordenes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'orden_id' => 'required|exists:ordenes_servicio,id',
            'fecha' => 'required|date',
            'horas_trabajadas' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        Asistencia::create($request->all());
        return redirect()->route('asistencias.index')->with('success', '✅ Asistencia registrada correctamente.');
    }

    public function edit(Asistencia $asistencia)
    {
        $tecnicos = Usuario::where('rol', 'tecnico')->get();
        $ordenes = OrdenServicio::all();
        return view('asistencias.edit', compact('asistencia', 'tecnicos', 'ordenes'));
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'orden_id' => 'required|exists:ordenes_servicio,id',
            'fecha' => 'required|date',
            'horas_trabajadas' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $asistencia->update($request->all());
        return redirect()->route('asistencias.index')->with('success', '📝 Asistencia actualizada correctamente.');
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();
        return redirect()->route('asistencias.index')->with('success', '🗑️ Asistencia eliminada correctamente.');
    }
}
