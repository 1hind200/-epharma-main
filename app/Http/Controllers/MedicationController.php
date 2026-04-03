<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationController extends Controller
{
    public function index()
   {
    $pharmacy = \App\Models\Pharmacy::where('user_id', Auth::id())->first();
    $medications = Medication::where('pharmacy_id', $pharmacy->id)->get();

    return view('pharmacy.medications.index', compact('medications'));
}

    public function create()
    {
        return view('pharmacy.medications.create');
    }

    public function store(Request $request)
    {
       $pharmacy = \App\Models\Pharmacy::where('user_id', Auth::id())->first();

          Medication::create([
            'pharmacy_id' => $pharmacy->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('medications.index');
    }

    public function edit(Medication $medication)
    {
        return view('pharmacy.medications.edit', ['med' => $medication]);
    }

    public function update(Request $request, Medication $medication)
    {
        $medication->update($request->all());

        return redirect()->route('medications.index');
    }

    public function destroy(Medication $medication)
    {
        // Verify that the user owns the pharmacy
        $pharmacy = \App\Models\Pharmacy::where('user_id', Auth::id())->first();
        
        if (!$pharmacy || $medication->pharmacy_id != $pharmacy->id) {
            return back()->with('error', 'Unauthorized action.');
        }

        $medicationName = $medication->name;
        $medication->delete();

        return back()->with('success', "Medication '{$medicationName}' has been deleted successfully.");
    }
}