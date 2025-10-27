<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Usuario;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    // Listar todos los pagos
    public function index()
    {
        $pagos = Pago::with('usuario')->orderBy('fecha_pago', 'desc')->paginate(10);
        return view('pagos.index', compact('pagos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        $usuarios = Usuario::all();
        return view('pagos.create', compact('usuarios'));
    }

    // Guardar un nuevo pago
    public function store(Request $request)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'metodo' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
        ]);

        Pago::create($request->all());
        return redirect()->route('pagos.index')->with('success', '💰 Pago registrado correctamente.');
    }

    // Mostrar un pago individual
    public function show(Pago $pago)
    {
        return view('pagos.show', compact('pago'));
    }

    // Mostrar formulario de edición
    public function edit(Pago $pago)
    {
        $usuarios = Usuario::all();
        return view('pagos.edit', compact('pago', 'usuarios'));
    }

    // Actualizar un pago
    public function update(Request $request, Pago $pago)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'metodo' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $pago->update($request->all());
        return redirect()->route('pagos.index')->with('success', '✅ Pago actualizado correctamente.');
    }

    // Eliminar un pago
    public function destroy(Pago $pago)
    {
        $pago->delete();
        return redirect()->route('pagos.index')->with('success', '🗑️ Pago eliminado correctamente.');
    }
}
