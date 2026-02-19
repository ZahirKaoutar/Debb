<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sprint;
use App\Models\Classe;

class SprintController extends Controller
{
    public function index()
    {
        $sprints = Sprint::with('classe')->get(); // charger la relation
        return view('admin.sprint.index', compact('sprints'));
    }

    public function create()
    {
        $classes = Classe::all();
        return view('admin.sprint.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required',
            'ordre' => 'required',
            'classes_id' => 'required|exists:classes,id'
        ]);

        Sprint::create([
            'name' => $request->name,
            'duration' => $request->duration,
            'ordre' => $request->ordre,
            'classes_id' => $request->classes_id,
        ]);

        return redirect()->route('sprint.index')->with('success', 'Sprint créé avec succès !');
    }

    public function edit(string $id)
    {
        $sprint = Sprint::findOrFail($id);
        $classes = Classe::all();
        return view('admin.sprint.edite', compact(['sprint', 'classes']));
    }

    public function update(Request $request, string $id)
    {
        $sprint = Sprint::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required',
            'ordre' => 'required',
            'classes_id' => 'required|exists:classes,id'
        ]);

        $sprint->update([
            'name' => $request->name,
            'duration' => $request->duration,
            'ordre' => $request->ordre,
            'classes_id' => $request->classes_id,
        ]);

        return redirect()->route('sprint.index');
    }

    public function destroy(string $id)
    {
        $sprint = Sprint::findOrFail($id);
        $sprint->delete();

        return redirect()->route('sprint.index');
    }
}
