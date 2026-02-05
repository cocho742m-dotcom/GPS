<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Vehiculo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function downloadPdf()
    {
        $movimientos = Movimiento::with(['vehiculo', 'buque'])
            ->orderBy('fecha_ingreso', 'desc')
            ->get();

        $totalMovimientos = $movimientos->count();
        $vehiculosActivos = Vehiculo::where('estado', 'activo')->count();

        // Prepare data for the chart (Operations by Vehicle Type)
        $chartData = $movimientos->groupBy('vehiculo.tipo')
            ->map(function ($group) {
                return $group->count();
            });

        $labels = $chartData->keys()->map(fn($k) => ucfirst($k))->implode("','");
        $data = $chartData->values()->implode(",");

        // QuickChart URL construction
        $chartUrl = "https://quickchart.io/chart?c={type:'pie',data:{labels:['$labels'],datasets:[{data:[$data]}]}}";


        $pdf = Pdf::loadView('reports.operations_pdf', [
            'movimientos' => $movimientos,
            'totalMovimientos' => $totalMovimientos,
            'vehiculosActivos' => $vehiculosActivos,
            'chartUrl' => $chartUrl,
            'date' => Carbon::now()->format('d/m/Y H:i')
        ]);

        return $pdf->download('reporte_operaciones.pdf');
    }
}
