<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::withCount('movimientos')
            ->orderBy('placa')
            ->get();

        return Inertia::render('Vehiculos/Index', [
            'vehiculos' => $vehiculos
        ]);
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load(['movimientos.buque']);

        return Inertia::render('Vehiculos/Show', [
            'vehiculo' => $vehiculo,
            'movimientos' => $vehiculo->movimientos()->with('buque')->orderBy('fecha_ingreso', 'desc')->get()
        ]);
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $validated = $request->validate([
            'placa' => 'required|string|max:255|unique:vehiculos,placa,' . $vehiculo->id,
            'estado' => 'required|string|in:activo,inactivo,mantenimiento',
        ]);

        $vehiculo->update($validated);

        return redirect()->back()->with('success', 'Vehículo actualizado correctamente');
    }
}
