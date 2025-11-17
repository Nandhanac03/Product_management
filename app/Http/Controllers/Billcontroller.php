<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Bills;

class Billcontroller extends Controller
{
    //
      public function index()
    {
        $bills = Bills::all(); 
        return view('bills.index', compact('bills')); 
    }
}
