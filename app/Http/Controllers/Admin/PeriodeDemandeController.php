<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeDemandeController extends Controller
{
    public function index()
    {
        $periodes = Periode::all();
        return view('admin.periodes.index', compact('periodes'));
    }

    public function create()
    {
        return view('admin.periodes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        Periode::create($request->only('date_debut', 'date_fin'));

        return redirect()->route('admin.periodes.index')->with('success', 'Période enregistrée avec succès.');
    }
}

