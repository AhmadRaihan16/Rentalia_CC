<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    public function publicIndex()
    {
        $mobils = Mobil::where('deleted_at')->get();

        return view('customer.dashboard', compact('mobils'));
    }
    
    public function index()
    {
        $mobils = Mobil::all();

        return view('mobil.index', compact('mobils'));
    }
}