<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pharmacy.dashboard', compact('user'));
    }
}
