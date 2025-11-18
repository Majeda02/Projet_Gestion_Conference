<?php

use App\Http\Controllers\MyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisiteurController;
use App\Models\Participant;


Route::get('/',[Mycontroller::class, 'index']);
Route::get('/about-us',[Mycontroller::class, 'about']);
Route::get('/contact',[Mycontroller::class, 'contact']);
Route::get('/program',[Mycontroller::class, 'program']);
Route::get('/speaker',[Mycontroller::class, 'speaker']);
Route::get('/table', [MyController::class, 'table']);

//login&logout

Route::get('/login',[AdminController::class , 'login']);
Route::post('/login',[AdminController::class , 'check_login']);
Route::get('/login/logout',[AdminController::class , 'logout']);

//Profile
Route::post('/adminTable', [AdminController::class, 'store'])->name("store.admin");
Route::get('/adminTable/{id}', [AdminController::class, 'adminTable']);
Route::get('/myprofile/{id}', [AdminController::class, 'myprofile'])->name("admin.myprofile");

Route::get('/editInfo', [AdminController::class, 'editInfo']);
Route::post('/editInfo', [AdminController::class, 'editInfo'])->name("store.admin");


//dashboard
Route::get('/dashboard/{id}', [AdminController::class, 'dashboard']);
Route::get('/attestation/{id}', [AdminController::class, 'attestation']);
Route::get('/dashboard/{id}', [AdminController::class, 'afficherTotalInscrits']);



//table
Route::get('/table/{id}', [AdminController::class, 'table'])->name('admin.table');;
Route::get('/delete/{id}/{adminId}', [AdminController::class, 'delete']);
Route::get('remove/{id}/{adminId}', [AdminController::class, 'remove']);
Route::get('edit/{id}', [AdminController::class, 'edit']);
Route::put('update-data/{id}', [AdminController::class, 'update']);

// Route pour afficher le formulaire
Route::get('/register', [MyController::class, 'register'])->name('register');

//Pour traiter
Route::post('/registerVisiteur', [VisiteurController::class, 'store'])->name("store.visiteur");
Route::post('/registerParticipant', [ParticipantController::class, 'store'])->name("store.participant");

//Pour le success
Route::get('/register/success', [MyController::class, 'success'])->name('success');

//Contact
Route::post('/contact-submit', [ContactController::class, 'submit'])->name('contact.submit');