<?php

namespace App\Http\Controllers;

use App\Models\TipoMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TipoMovimientoController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        return response()->json(TipoMovimiento::all());
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|unique:tipo_movimientos,nombre',
        ]);

        TipoMovimiento::create($validated);

        return redirect()->back()->with('success', 'Tipo de movimiento agregado');
    }

    public function destroy(TipoMovimiento $tipoMovimiento)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $tipoMovimiento->delete();

        return redirect()->back()->with('success', 'Tipo de movimiento eliminado');
    }
}
