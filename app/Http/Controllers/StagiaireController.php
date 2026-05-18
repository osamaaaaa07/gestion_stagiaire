<?php

namespace App\Http\Controllers;
use App\Models\Stagiaire;
use App\Models\Module;
use Illuminate\Http\Request;

class StagiaireController extends Controller
{
    public function index()
    {
        $stagiaires = Stagiaire::all();
        return view('stagiaires.index', compact('stagiaires'));
    }

    public function create()
    {
        $modules = Module::all();
        return view('stagiaires.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);
        $stagiaire = Stagiaire::create($request->all());
        $stagiaire->modules()->attach($request->modules);
        return redirect('/stagiaires');
    }

    public function edit($id)
    {
        $stagiaire = Stagiaire::find($id);
        $modules = Module::all();
        $selectedModules = $stagiaire->modules->pluck('id')->toArray();
        return view('stagiaires.edit', compact('stagiaire', 'modules', 'selectedModules'));
    }

    public function update(Request $request, $id)
    {
        $stagiaire = Stagiaire::find($id);
        $request->validate([
            'nom' => 'required|string|min:2|max:100',
            'prenom' => 'required|string|min:2|max:100',
            'age' => 'required|integer|min:16|max:40',
            'modules' => 'nullable|array',
            'modules.*' => 'exists:modules,id',
        ]);
        $stagiaire->update($request->all());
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
