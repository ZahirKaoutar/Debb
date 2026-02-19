<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Imports\EtudiantsImport;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function create(){
        return view('admin.etudiant.create');
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        Excel::import(new EtudiantsImport, $request->file('file'));

        return back()->with('success','Étudiants importés avec succès');
    }
}

