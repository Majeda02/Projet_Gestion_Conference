<?php

namespace App\Http\Controllers;
use App\Mail\VisiteurConfirmation;
use App\Models\Participant;
use App\Models\Visiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VisiteurController extends Controller
{
   
    public function store(Request $request)
    {
        $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'age' => 'required|integer|min:18',
            'Gender'=>'required',
            'number'=>'required',
            'email' => 'required|email',
            'thematic' => 'required',
            'axe' => 'required',
            // Ajoutez des règles de validation pour d'autres champs si nécessaire
        ]);

        // Créer un nouvel utilisateur
        $visiteur = new Visiteur();
        $visiteur->firstName = $request->input('firstName');
        $visiteur->lastName = $request->input('lastName');
        $visiteur->age = $request->input('age');
        $visiteur->Gender= $request->input('Gender');
        $visiteur->number = $request->input('number');
        $visiteur->email = $request->input('email');
        $visiteur->thematic = $request->input('thematic');
        $visiteur->axe = $request->input('axe');
        // Ajoutez d'autres attributs si nécessaire
        // Enregistrer l'utilisateur dans la base de données
        $visiteur->save();
        $code = $this->generateConfirmationCode(); 
        Mail::to($visiteur->email)->send(new VisiteurConfirmation($visiteur->firstName, $code));
        // Rediriger vers une page de succès
        return redirect()->route('success');
    }
     // Méthode pour générer un code de confirmation
     private function generateConfirmationCode()
     {
         return uniqid(); // Générez un identifiant unique
     }
 

}