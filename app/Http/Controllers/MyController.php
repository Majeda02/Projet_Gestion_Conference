<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;

class MyController extends Controller
{
    public function index(){
        return view('welcome');
    }
    public function about(){
        return view('about');
    }
    public function contact(){
        return view('contact');
    }
    public function program(){
        return view ('program');
    }
    public function register(){
        return view ('register');
    }
    public function speaker(){
        return view ('speaker');
    }
    public function success()
    {
        return view('success'); 
    }

    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show(string $id)
    {
        //
    }
    public function destroy(string $id)
    {
        //
    }
}
