<?php



namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Participant;
use App\Models\Visiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
// Login
    public function login()
    {
        return view('Admin.login');
    }
// Check login
    public function check_login(Request $request)
    {
        $admin = Admin::where(['email' => $request->email, 'password' => sha1($request->password)])->first();
        if ($admin) {
            session(['adminData' => $admin]);
            return redirect('/dashboard/'.$admin->id); 
        } else {
            return redirect('/login')->with('msg', 'Invalid username or password');
        }
    }
// Logout
    public function logout()
    {
        session()->forget('adminData');
        return redirect('/login');
    }
// Dashboard view
    public function dashboard($id)
      {
             $admin=Admin::find($id);
             return view('Admin.dashboard', compact('admin'));
          
      }
//Admin profile      
    public function myprofile($id)
      {
          $admin = Admin::find($id);
          return view('Admin.myprofile', compact('admin'));
      }
// Admin actions
public function attestation($id)
{
    $admin = Admin::find($id);
    return view('Admin.attestation', compact('admin'));
}
public function table($id)
{
    $admin = Admin::find($id);
    $visiteur = Visiteur::all();
    $participant = Participant::all();
    return view('Admin.table', compact('admin', 'visiteur', 'participant'));
}

public function adminTable($id)
    {
        $alladmins = Admin::all(); // Get all admins
        $admin = Admin::find($id);
        return view('Admin.adminTable', compact('admin', 'alladmins'));
    }

public function edit($id)
    {
        $admin = Admin::find($id);
        return view('Admin.editInfo', compact('admin'));
    }


public function update(Request $request, $id)
    {
        $admin = Admin::find($id);
        $admin->firstName = $request->input('firstName');
        $admin->lastName = $request->input('lastName');
        $admin->email = $request->input('email');
        $admin->number = $request->input('number');
        $admin->Gender = $request->input('Gender');
        $admin->adress = $request->input('adress');
        $admin->society = $request->input('society');
        $admin->role = $request->input('role');
        $admin->update();

        return redirect()->route('admin.myprofile', $admin->id);
    }

    

public function delete($id, $adminId)
    {   
        $admin = Admin::find($adminId);
        $visiteur = Visiteur::find($id);
        $visiteur->delete();
        return redirect()->route('admin.table', ['id' => $adminId])->with('success', 'Deleted Successfully');
    }

public function remove($id , $adminId)
    {
        $admin = Admin::find($adminId);
        $participant = Participant::find($id);
        $participant->delete();
        return redirect()->route('admin.table', ['id' => $adminId])->with('success', 'Deleted Successfully');    
    }


public function insert(Request $request)
    {
        $admin = new Admin();
        $admin->firstName = $request->input('firstName');
        $admin->lastName = $request->input('lastName');
        $admin->email = $request->input('email');
        $admin->number = $request->input('number');
        $admin->Gender = $request->input('Gender');
        $admin->adress = $request->input('adress');
        $admin->society = $request->input('society');
        $admin->role = $request->input('role');
        $admin->save();

        // Get newly created admin ID
        $adminId = $admin->id;

        // Redirect to admin table page with new admin ID in URL
        return redirect()->route('admin.table')->with('success', "Admin created successfully");
    }

public function afficherTotalInscrits($id)
    {
        $admin=Admin::find($id);
        $totalvisiteurs = Visiteur::count();
        $totalparticipants = Participant::count();

        $pourcentageVisiteurs = ($totalvisiteurs / ($totalvisiteurs + $totalparticipants)) * 100;
        $pourcentageParticipants = ($totalparticipants / ($totalvisiteurs + $totalparticipants)) * 100;

        $participantsMaleCount = Participant::where('Gender', 'male')->count();
        $participantsFemaleCount = Participant::where('Gender', 'female')->count();

        $visitorsMaleCount = Visiteur::where('Gender', 'male')->count();
        $visitorsFemaleCount = Visiteur::where('Gender', 'female')->count();

        // Count visitors and participants by theme
        $visiteursParTheme = Visiteur::select('thematic', \DB::raw('count(*) as total'))
            ->groupBy('thematic')
            ->pluck('total', 'thematic');

        $participantsParTheme = Participant::select('thematic', \DB::raw('count(*) as total'))
            ->groupBy('thematic')
            ->pluck('total', 'thematic');

        return view('Admin.dashboard', [
            'totalvisiteurs' => $totalvisiteurs,
            'totalparticipants' => $totalparticipants,
            'pourcentageVisiteurs' => $pourcentageVisiteurs,
            'pourcentageParticipants' => $pourcentageParticipants,
            'participantsMaleCount' => $participantsMaleCount,
            'participantsFemaleCount' => $participantsFemaleCount,
            'visitorsMaleCount' => $visitorsMaleCount,
            'visitorsFemaleCount' => $visitorsFemaleCount,
            'visiteursParTheme' => $visiteursParTheme,
            'participantsParTheme' => $participantsParTheme,

            'admin'=>$admin
          
        ]);
    }
}