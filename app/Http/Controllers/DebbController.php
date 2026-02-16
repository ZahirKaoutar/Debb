<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DebbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $evaluations = Evaluation::with('competences')
                ->where('apprenant_id', $apprenant->id)
                ->orderBy('created_at', 'desc')
                ->get();
            return view ('formateur.Debb.affiche',compact('evaluations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formateur.Debb.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{

    $evaluation = Evaluation::create([
        'brief_id' => $request->brief_id,
        'apprenant_id' => $request->apprenant_id,
        'teacher_id' => auth()->id(),
        'comment' => $request->comment,
    ]);

    // associer chaque compétence avec son niveau
    foreach($request->competences as $competence_id => $niveau) {
        $evaluation->competences()->attach($competence_id, ['niveau' => $niveau]);
    }

    return redirect()->back()->with('success', 'Débriefing enregistré avec succès !');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
