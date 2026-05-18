<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Stagiaire;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::all();
        return view('modules.index', compact('modules'));
    }

    public function create()
    {
        $stagiaires = Stagiaire::all();
        return view('modules.create', compact('stagiaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'stagiaires' => 'nullable|array',
            'stagiaires.*' => 'exists:stagiaires,id',
        ]);
        $module = Module::create($request->all());
        $module->stagiaires()->attach($request->stagiaires);
        return redirect('/modules');
    }

    public function edit($id)
    {
        $module = Module::find($id);
        $stagiaires = Stagiaire::all();
        $selectedStagiaires = $module->stagiaires->pluck('id')->toArray();
        return view('modules.edit', compact('module', 'stagiaires', 'selectedStagiaires'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::find($id);
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'stagiaires' => 'nullable|array',
            'stagiaires.*' => 'exists:stagiaires,id',
        ]);
        $module->update($request->all());
        $module->stagiaires()->sync($request->stagiaires);
        return redirect('/modules');
    }
    public function destroy($id)
    {
        $module = Module::find($id);
        $module->stagiaires()->detach();
        $module->delete();
        return redirect('/modules');
    }

    public function module_stagiaire($id)
    {
        $module = Module::find($id);
        $stagiaires = $module->stagiaires;
        return view('modules.module_stagiaire', compact('module', 'stagiaires'));
    }
}

