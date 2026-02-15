<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DossierController extends Controller
{
    public function index()
    {
        $dossiers = Dossier::where('service_id', Auth::user()->service_id)->get();
        return view('dossiers.index', compact('dossiers'));
    }

    public function create()
    {
        return view('dossiers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'reference' => 'required|unique:dossiers',
            'patient_name' => 'required',
        ]);

        Dossier::create([
            'reference' => $request->reference,
            'patient_name' => $request->patient_name,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'en_attente',
            'service_id' => Auth::user()->service_id,
        ]);

        return redirect()->route('dossiers.index');
    }

    public function edit(Dossier $dossier)
    {
        return view('dossiers.edit', compact('dossier'));
    }

    public function update(Request $request, Dossier $dossier)
    {
        $request->validate([
            'reference' => 'required',
            'patient_name' => 'required',
        ]);

        $dossier->update([
    'reference' => $request->reference,
    'patient_name' => $request->patient_name,
    'date_of_birth' => $request->date_of_birth,
    'status' => $request->status,
]);

        return redirect()->route('dossiers.index');
    }

    public function destroy(Dossier $dossier)
    {
        $dossier->delete();
        return redirect()->route('dossiers.index');
    }
}
