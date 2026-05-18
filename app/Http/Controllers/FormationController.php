<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::all();
        return view('formations.index', compact('formations'));
    }

    public function create()
    {
        return view('formations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        Formation::create($validated);

        return redirect('/formations');
    }

    public function edit($id)
    {
        $formation = Formation::findOrFail($id);
        return view('formations.edit', compact('formation'));
    }

    public function update(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $formation->update($validated);

        return redirect('/formations');
    }

    public function destroy($id)
    {
        Formation::findOrFail($id)->delete();

        return redirect('/formations');
    }

    public function formation_stagiaire($id)
    {
        $formation = Formation::findOrFail($id);
        $stagiaires = $formation->stagiaires;
        return view('formations.formation_stagiaire', compact('formation', 'stagiaires'));
    }
}
