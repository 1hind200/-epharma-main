<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medication;

class ClientController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('client.dashboard', compact('user'));
    }

    public function catalogue()
    {
        $medications = Medication::with('pharmacy')->get();

        return view('client.catalogue', compact('medications'));
    }
}