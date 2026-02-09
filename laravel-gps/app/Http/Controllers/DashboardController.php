<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Vehiculo;
use App\Models\Buque;
use App\Models\TipoMovimiento;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento::with(['vehiculo', 'buque'])
            ->orderBy('fecha_ingreso', 'desc')
            ->get();

        $performanceData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->translatedFormat('M');

            $monthMovements = Movimiento::whereYear('fecha_ingreso', $date->year)
                ->whereMonth('fecha_ingreso', $date->month)
                ->get();

            $totalMinutes = 0;
            foreach ($monthMovements as $mov) {
                if ($mov->fecha_ingreso && $mov->fecha_salida) {
                    $ingreso = Carbon::parse($mov->fecha_ingreso);
                    $salida = Carbon::parse($mov->fecha_salida);
                    $totalMinutes += $ingreso->diffInMinutes($salida);
                }
            }

            $performanceData[] = [
                'month' => $monthName,
                'hours' => round($totalMinutes / 60, 1),
                'count' => $monthMovements->count()
            ];
        }

        $operationsDistribution = Movimiento::selectRaw('tipo_movimiento as label, count(*) as value')
            ->groupBy('tipo_movimiento')
            ->get();

        $tiposMovimiento = TipoMovimiento::all();

        // Get unique buque names for autocomplete
        $buques = Buque::distinct()->orderBy('nombre')->pluck('nombre');

        return Inertia::render('Dashboard', [
            'movimientos' => $movimientos,
            'performanceData' => $performanceData,
            'operationsDistribution' => $operationsDistribution,
            'tiposMovimiento' => $tiposMovimiento,
            'buques' => $buques // Pass buques list
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'placa' => 'required|string',
            'bodega' => 'nullable|string', // Changed to nullable
            'tipo_movimiento' => 'required|string',
            'fecha_ingreso' => 'required|date',
            'fecha_salida' => 'nullable|date',
            'buque_nombre' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'foto_base64' => 'nullable|string',
        ]);

        Log::info('Tentativa de guardado:', $validated);

        try {
            // Manejo de Vehículo
            $vehiculo = Vehiculo::firstOrCreate(
                ['placa' => strtoupper(trim($validated['placa']))],
                ['estado' => 'activo']
            );
            Log::info('Vehiculo ID: ' . $vehiculo->id);

            // Manejo de Buque
            $buqueId = null;
            if (!empty(trim($validated['buque_nombre']))) {
                $buque = Buque::firstOrCreate(
                    ['nombre' => strtoupper(trim($validated['buque_nombre']))]
                );
                $buqueId = $buque->id;
                Log::info('Buque ID: ' . $buqueId);
            }

            $movimiento = Movimiento::create([
                'vehiculo_id' => $vehiculo->id,
                'buque_id' => $buqueId,
                'bodega' => trim($validated['bodega']),
                'tipo_movimiento' => trim($validated['tipo_movimiento']),
                'fecha_ingreso' => Carbon::parse($validated['fecha_ingreso']),
                'fecha_salida' => $validated['fecha_salida'] ? Carbon::parse($validated['fecha_salida']) : null,
                'foto_base64' => $validated['foto_base64'],
                'observaciones' => trim($validated['observaciones']),
            ]);
            Log::info('Movimiento creado ID: ' . $movimiento->id);

            return redirect()->back()->with('success', 'Movimiento registrado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al guardar movimiento: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Movimiento $movimiento)
    {
        if (!$request->user()->isAdmin()) {
            return redirect()->back()->with('error', 'No tienes permisos para realizar esta acción.');
        }

        $validated = $request->validate([
            'placa' => 'required|string',
            'bodega' => 'nullable|string', // Changed to nullable
            'tipo_movimiento' => 'required|string',
            'fecha_ingreso' => 'required|date',
            'fecha_salida' => 'nullable|date',
            'buque_nombre' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'foto_base64' => 'nullable|string',
        ]);

        Log::info('Tentativa de actualización ID ' . $movimiento->id, $validated);

        try {
            // Actualizar Vehículo si cambió
            $vehiculo = Vehiculo::firstOrCreate(
                ['placa' => strtoupper(trim($validated['placa']))],
                ['estado' => 'activo']
            );

            // Actualizar Buque
            $buqueId = null;
            if (!empty(trim($validated['buque_nombre']))) {
                $buque = Buque::firstOrCreate(
                    ['nombre' => strtoupper(trim($validated['buque_nombre']))]
                );
                $buqueId = $buque->id;
            }

            $movimiento->update([
                'vehiculo_id' => $vehiculo->id,
                'buque_id' => $buqueId,
                'bodega' => trim($validated['bodega']),
                'tipo_movimiento' => trim($validated['tipo_movimiento']),
                'fecha_ingreso' => Carbon::parse($validated['fecha_ingreso']),
                'fecha_salida' => $validated['fecha_salida'] ? Carbon::parse($validated['fecha_salida']) : null,
                'foto_base64' => $validated['foto_base64'] ?? $movimiento->foto_base64,
                'observaciones' => trim($validated['observaciones']),
            ]);

            return redirect()->back()->with('success', 'Movimiento actualizado correctamente');
        } catch (\Exception $e) {
            Log::error('Error al actualizar movimiento: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, Movimiento $movimiento)
    {
        if (!$request->user()->isAdmin()) {
            return redirect()->back()->with('error', 'No tienes permisos para realizar esta acción.');
        }

        $movimiento->delete();
        return redirect()->back()->with('success', 'Movimiento eliminado correctamente');
    }

    public function clearAll(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return redirect()->back()->with('error', 'No tienes permisos para realizar esta acción.');
        }

        Movimiento::truncate();
        return redirect()->back()->with('success', 'Todos los movimientos han sido eliminados');
    }
}
