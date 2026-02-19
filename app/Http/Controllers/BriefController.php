<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sprint;
use App\Models\Classe;
use App\Models\Brief;
use App\Models\Competence;
class BriefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $briefs=Brief::with('sprint')->get();
        return view('formateur.Brief.index',compact('briefs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sprints=Sprint::all();
        $classes=classe::all();
        $competences=competence::all();
        return view('formateur.Brief.create',compact(['sprints','classes','competences']));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Créer le brief directement avec la classe_id
    $brief = Brief::create([
        'title' => $request->title,
        'description' => $request->description,
        'duration' => $request->duration,
        'type' => strtolower(trim($request->type)), // individuel / collectif
        'sprint_id' => $request->sprint_id,
        'teacher_id' => 2,
        'classe_id' => $request->classe_id, // nouvelle colonne
    ]);

    // Si des compétences sont choisies
    if ($request->competences) {
        $brief->competences()->sync($request->competences);
    }

    return redirect()->back()->with('success','Brief créé et associé à la classe !');
}


    /**
     * Display the specified resource.
     */

public function show($id)
{

$brief=Brief::with(['competences','classe','sprint','evaluation'])->findOrFail($id);
    return view('formateur.Brief.show', compact('brief'));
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

    $brief->update([
        'title' => $request->title,
        'description' => $request->description,
        'duration' => $request->duration,
        'type' => strtolower(trim($request->type)), // individuel / collectif
        'sprint_id' => $request->sprint_id,
        'teacher_id' => 2,
        'classe_id' => $request->classes_id, // nouvelle colonne
    ]);
      if ($request->competences) {
        $brief->competences()->sync($request->competences);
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
public function byBrief($brief_id)
{
    $livrables = Livrable::with('user','brief')
        ->where('brief_id',$brief_id)
        ->get();

    return view('formateur.livrables.index', compact('livrables'));
}


}
