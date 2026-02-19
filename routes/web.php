<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebbController;
use App\Http\Controllers\BriefController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LivrableController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\CompetenceController;


Route::get('/', function () {
    return view('welcome');
});
Route::resource('/debb',DebbController::class);

Route::resource('briefs',BriefController::class);
Route::get('debb/create/{brief?}', [DebbController::class, 'create'])->name('debb.create');
Route::post('debb/store', [DebbController::class, 'store'])->name('debb.store');

Route::get('/brief/{id}/livrables', [BriefController::class,'byBrief'])
    ->name('livrables.byBrief');
Route::get('dasboardf',[DashboardController::class,'dashbordf'])->name('dashboardf');
Route::get('dasboardA',[DashboardController::class,'dashbordA'])->name('dashboardA');
Route::get('classeF',[DashboardController::class,'classeF'])->name('classeF');
Route::resource('livrables',LivrableController::class);
Route::resource('sprint',SprintController::class);
Route::resource('classe',ClasseController::class);
Route::resource('competences',CompetenceController::class);




