<?php

namespace App\Http\Controllers;

use App\Models\TipoMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class TipoMovimientoController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return Inertia::render('TipoMovimientos/Index', [
            'tipos' => TipoMovimiento::all()
        ]);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|unique:tipo_movimientos,nombre',
        ]);

        TipoMovimiento::create($validated);

        return redirect()->back()->with('success', 'Tipo de movimiento agregado');
    }

    public function update(Request $request, TipoMovimiento $tipoMovimiento)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                Rule::unique('tipo_movimientos')->ignore($tipoMovimiento->id),
            ],
        ]);

        $tipoMovimiento->update($validated);

        return redirect()->back()->with('success', 'Tipo de movimiento actualizado');
    }

    public function destroy(TipoMovimiento $tipoMovimiento)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $tipoMovimiento->delete();

        return redirect()->back()->with('success', 'Tipo de movimiento eliminado');
    }
}
