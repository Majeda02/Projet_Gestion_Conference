<?php

namespace App\Http\Controllers;
use App\Mail\ParticipationConfirmation;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class ParticipantController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'age' => 'required|integer|min:24',
            'Gender'=>'required',
            'number'=>'required',
            'email' => 'required|email',
            'thematic' => 'required',
            'axe' => 'required',
            'phdFile' => 'required',
        ]);

        $participant = new Participant();
        $participant->firstName = $request->input('firstName');
        $participant->lastName = $request->input('lastName');
        $participant->age = $request->input('age');
        $participant->Gender = $request->input('Gender');
        $participant->number = $request->input('number');
        $participant->email = $request->input('email');
        $participant->thematic = $request->input('thematic');
        $participant->axe = $request->input('axe');

        // Handle the PhD file upload
        if ($request->hasFile('phdFile')) {
            $file = $request->file('phdFile');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $participant->phdFile = $filename;
        }

        // Save the participant in the database
        $participant->save();

        $code = $this->generateConfirmationCode(); 

        Mail::to($participant->email)->send(new ParticipationConfirmation($participant->firstName, $code)); // Assurez-vous d'avoir le code de confirmation à envoyer

        // Redirect to a success page
        return redirect()->route('success');
    }
    
    // Méthode pour générer un code de confirmation
    private function generateConfirmationCode()
    {
        return uniqid(); // Générez un identifiant unique
    }

    
}