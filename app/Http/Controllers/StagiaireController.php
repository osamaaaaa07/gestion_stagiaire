<?php

namespace App\Http\Controllers;
use App\Models\Formation;
use App\Models\Module;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class StagiaireController extends Controller
{
    public function index()
    {
        $stagiaires = Stagiaire::with('formation')->get();
        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        $modules = Module::all();
        $formations = Formation::all();
        return view('stagiaires.create', compact('modules', 'formations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
            'formation_id' => 'required|exists:formations,id',
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);
        $stagiaire = Stagiaire::create($request->only(['nom', 'prenom', 'age', 'formation_id']));
        $stagiaire->modules()->attach($request->modules);
        return redirect('/stagiaires');
    }

    public function edit($id)
    {
        $stagiaire = Stagiaire::find($id);
        $modules = Module::all();
        $formations = Formation::all();
        $selectedModules = $stagiaire->modules->pluck('id')->toArray();
        return view('stagiaires.edit', compact('stagiaire', 'modules', 'formations', 'selectedModules'));
    }

    public function update(Request $request, $id)
    {
        $stagiaire = Stagiaire::find($id);
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
            'formation_id' => 'required|exists:formations,id',
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);
        $stagiaire->update($request->only(['nom', 'prenom', 'age', 'formation_id']));
        $stagiaire->modules()->sync($request->modules);
        return redirect('/stagiaires');
    }

    public function destroy($id)
    {
        $stagiaire = Stagiaire::find($id);
        $stagiaire->modules()->detach();
        $stagiaire->delete();
        return redirect('/stagiaires');
    }

    public function stagiaire_module($id)
    {
        $stagiaire = Stagiaire::find($id);
        $modules = $stagiaire->modules;
        return view('stagiaires.stagiaire_module', compact('stagiaire', 'modules'));
    }
}   
