<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Classe;
use Maatwebsite\Excel\Facades\Excel;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        $classes=Classe::all();
        return view('admin.classe.index',compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers=User::where('role','teacher')->get();
       return view('admin.classe.create',compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{

    $request->validate([
        'name' => 'required',
        'teacher_id' => 'required',
        'description'=>'required',

    ]);

    // // 1️⃣ créer classe
    $classe = Classe::create([
        'name' => $request->name,
        'description' => $request->description,
        'teacher_id' => $request->teacher_id,

    ]);

    $rows = Excel::toArray([], $request->file('file'));

    foreach ($rows[0] as $index => $row) {

        if ($index == 0) continue; // skip header

        User::create([
            'name' => $row[0],
            'email' => $row[1],
            'password' => bcrypt($row[2]),
            'role' => 'apprenant',
            'classes_id' => $classe->id
        ]);
    }

    return redirect()->route('classe.index')
        ->with('success','Classe + étudiants créés avec succès');
 }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    $classe = Classe::with('apprenants')->findOrFail($id);

    return view('admin.classe.show', compact('classe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $classe=Classe::findOrFail($id);
        return view('admin.classe.update',compact('classe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $classe=Classe::findOrFail($id);
        $request->validate([
            'name'=>'required',
            'description'=>'required',
        ]);
        $classe->update([
            'name'=>$request->name,
            'description'=>$request->description,
        ]);
        return  redirect()->route('classe.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $classe=Classe::findOrFail($id);
          $classe->delete();
           return  redirect()->route('classe.index');
    }
}
