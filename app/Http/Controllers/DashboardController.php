<?php

namespace App\Http\Controllers;
use App\Models\Livrable;
use App\Models\Brief;
use App\Models\Evaluation;
use App\Models\Competence;
use App\Models\Sprint;
use App\Models\Classe;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashbordf(){
         return view('formateur.dashboard',[
        'briefsCount' => Brief::count(),
        'livrablesCount' => Livrable::count(),
        'debriefingsCount' => Evaluation::count(),
        'livrables' => Livrable::with(['user','brief'])->latest()->take(5)->get()
    ]);
    }
    public function dashbordA(){


        $competencesCount = Competence::count();
        $sprintsCount = Sprint::count();
        $classesCount = Classe::count();

        return view('admin.dashboardA', compact(
            'competencesCount',
            'sprintsCount',
            'classesCount'
        ));


    }
    public function classeF(){
        $classe=Classe::where('teacher_id',auth()->user()->id)->get();
        return view('formateur.classe',compact('classe'));
    }
}
