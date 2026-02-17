<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BriefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $briefs=Brief::all();
        return view('formateur.Brief.affichage',compact('briefs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formateur.Brief.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Créer le brief
    $brief = Brief::create([
        'title' => $request->title,
        'description' => $request->description,
        'duration' => $request->duration,
        'type' => $request->type, // individuel / collectif
        'sprint_id' => $request->sprint_id,
        'teacher_id' => auth()->id(),
    ]);

    // Récupérer la classe choisie par le teacher
    $classe = Classe::find($request->classe_id);

    // Associer tous les apprenants de la classe au brief
    if ($classe) {
        $apprenants_ids = $classe->apprenants->pluck('id')->toArray();
        $brief->apprenants()->sync($apprenants_ids);
    }

    return redirect()->back()->with('success','Brief créé et assigné à tous les apprenants de la classe !');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lettre= $request->input('lettre');
        $BriefSearch=Brief::when($lettre,function($lettre,$query){
            $query->where($letter,'LIKE',$letter,'%')->get();
        });
        return view('formateur.Brief.show', compact('briefs', 'letter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brief=Brief::find($id);
        return view("formateur.Brief.edit",compact('brief'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $brief = Brief::findOrFail($id);

    // mettre à jour les infos du brief
    $brief->update([
        'title' => $request->title,
        'description' => $request->description,
        'duration' => $request->duration,
        'type' => $request->type,
        'sprint_id' => $request->sprint_id,
    ]);

    // récupérer la classe sélectionnée
    $classe = Classe::find($request->classe_id);

    // resynchroniser les apprenants de la classe
    if ($classe) {
        $apprenants_ids = $classe->apprenants->pluck('id')->toArray();
        $brief->apprenants()->sync($apprenants_ids);
    }

    return redirect()->route('briefs.index')
                     ->with('success','Brief mis à jour avec succès');
}


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    $brief = Brief::findOrFail($id);



    // supprimer le brief
    $brief->delete();

    return redirect()->route('briefs.index')
                     ->with('success','Brief supprimé avec succès');
}

}
