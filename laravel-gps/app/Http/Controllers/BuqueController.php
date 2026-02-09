<?php

namespace App\Http\Controllers;

use App\Models\Buque;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BuqueController extends Controller
{
    public function index()
    {
        $buques = Buque::where('estado', 'activo')
            ->withCount('movimientos')
            ->orderBy('nombre')
            ->get();

        return Inertia::render('Buques/Index', [
            'buques' => $buques,
            'status' => 'active'
        ]);
    }

    public function history()
    {
        $buques = Buque::where('estado', 'finalizado')
            ->withCount('movimientos')
            ->orderBy('nombre')
            ->get();

        return Inertia::render('Buques/Index', [
            'buques' => $buques,
            'status' => 'history'
        ]);
    }

    public function finish(Buque $buque)
    {
        $buque->update(['estado' => 'finalizado']);
        return redirect()->back()->with('success', 'Motonave finalizada correctamente.');
    }

    public function activate(Buque $buque)
    {
        $buque->update(['estado' => 'activo']);
        return redirect()->back()->with('success', 'Motonave reactivada correctamente.');
    }

    public function show(Buque $buque)
    {
        $buque->load(['movimientos.vehiculo']);

        return Inertia::render('Buques/Show', [
            'buque' => $buque,
            'movimientos' => $buque->movimientos()->with('vehiculo')->orderBy('fecha_ingreso', 'desc')->get()
        ]);
    }

    public function exportPdf(Buque $buque)
    {
        $movimientos = $buque->movimientos()
            ->with('vehiculo')
            ->orderBy('fecha_ingreso', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.buque_pdf', [
            'buque' => $buque,
            'movimientos' => $movimientos
        ]);

        return $pdf->download("reporte_{$buque->nombre}.pdf");
    }
}
