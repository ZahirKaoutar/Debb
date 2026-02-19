<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evaluation;
use App\Models\Brief;
use App\Models\User;
use App\Models\Competence;
use App\Models\EvaluationCompetence;


class DebbController extends Controller
{

    public function index()
    {
        $evaluations = Evaluation::with(['competences','brief','apprenant'])
            ->orderBy('created_at','desc')
            ->get();

        return view('formateur.Debb.affiche',compact('evaluations'));
    }


   public function create($briefId = null)
{
    $briefs = Brief::all();
    $apprenants = User::where('role', 'apprenant')->get();
    $competences = [];

    if ($briefId) {
        $competences = Brief::find($briefId)?->competences ?? [];
    }

    return view('formateur.Debb.create', compact('briefs', 'apprenants', 'competences', 'briefId'));
}


    public function store(Request $request)
    {
        $evaluation = Evaluation::create([
            'brief_id' => $request->brief_id,
            'apprenant_id' => $request->apprenant_id,
            'teacher_id' => 2,
            'comment' => $request->comment,
        ]);


        if ($request->has('competences') && is_array($request->competences)) {
    foreach ($request->competences as $competence_id => $niveau) {
        EvaluationCompetence::create([
            'evaluation_id' => $evaluation->id,
            'competence_id' => $competence_id,

            'niveau' => $niveau
        ]);
    }
}






        return redirect()->route('debb.index')
            ->with('success','Débriefing enregistré avec succès');
    }


    public function show(string $id)
    {
         $evaluation = Evaluation::with([
        'brief',
        'apprenant',
        'teacher',
        'competences.competence' 
    ])->findOrFail($id);

        return view('formateur.Debb.show',compact('evaluation'));
    }


    public function edit(string $id)
    {
        $evaluation = Evaluation::with('competences')->findOrFail($id);
        $briefs = Brief::all();
        $apprenants = User::where('role','apprenant')->get();

        $competences = Competence::all();



        return view('formateur.Debb.edit',compact('evaluation','briefs','apprenants','competences'));
    }


    public function update(Request $request, string $id)
    {
        $evaluation = Evaluation::findOrFail($id);

        $evaluation->update([
            'brief_id' => $request->brief_id,
            'apprenant_id' => $request->apprenant_id,
            'comment' => $request->comment,
        ]);


     EvaluationCompetence::where('evaluation_id', $evaluation->id)->delete();


        if ($request->has('competences') && is_array($request->competences)) {
    foreach ($request->competences as $competence_id => $niveau) {
        EvaluationCompetence::create([
            'evaluation_id' => $evaluation->id,
            'competence_id' => $competence_id,

            'niveau' => $niveau
        ]);}}

        return redirect()->route('debb.index')
            ->with('success','Débriefing mis à jour');
    }


    public function destroy(string $id)
    {
        $evaluation = Evaluation::findOrFail($id);


            EvaluationCompetence::where('evaluation_id', $evaluation->id)->delete();


        $evaluation->delete();

        return redirect()->route('debb.index')
            ->with('success','Débriefing supprimé');
    }
}
