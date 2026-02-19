<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Competence;
class CompetenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $competences=Competence::all();
        return view('admin.competence.index',compact('competences'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.competence.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'label'=>'required|min:2',
            'code'=>'required'
        ]);
        Competence::create([
            'label'=>$request->label,
            'code'=>$request->code
        ]);
        return redirect()->route('competences.index');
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
       $competence=Competence::findOrFail($id);
       return view('admin.competence.edit',compact('competence'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $competence=Competence::findOrFail($id);
          $request->validate([
            'label'=>'required|min:2',
            'code'=>'required'
        ]);
        $competence->update([
            'label'=>$request->label,
            'code'=>$request->code
        ]);
         return redirect()->route('competences.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $competence=Competence::findOrFail($id);
         $competence->delete();
         return redirect()->route('competences.index');
    }
}
