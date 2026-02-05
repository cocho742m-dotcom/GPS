<?php

namespace App\Http\Controllers;

use App\Models\Buque;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BuqueController extends Controller
{
    public function index()
    {
        $buques = Buque::withCount('movimientos')
            ->orderBy('nombre')
            ->get();

        return Inertia::render('Buques/Index', [
            'buques' => $buques
        ]);
    }

    public function show(Buque $buque)
    {
        $buque->load(['movimientos.vehiculo']);

        return Inertia::render('Buques/Show', [
            'buque' => $buque,
            'movimientos' => $buque->movimientos()->with('vehiculo')->orderBy('fecha_ingreso', 'desc')->get()
        ]);
    }
}
