<?php

namespace App\Http\Controllers;
 use App\Models\Userlogin;
use Illuminate\Http\Request;

class Usercontroller extends Controller
{
    //
     public function index()
    {
        $user = Userlogin::all(); 
        return view('user.index', compact('user')); 
    }
}
