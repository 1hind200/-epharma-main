<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class PharmacyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('pharmacy.dashboard', compact('user'));
    }

    public function profile()
{
    $pharmacy = auth()->user()->pharmacy;

    return view('pharmacy.profile', compact('pharmacy'));
}

public function updateProfile(Request $request)
{
    $pharmacy = auth()->user()->pharmacy()->first();

    if (!$pharmacy) {
        return back()->with('error', 'Pharmacy not found');
    }

    $pharmacy->update([
        'name' => $request->name,
        'address' => $request->address,
        'phone' => $request->phone,
    ]);

    return redirect()->route('pharmacy.profile')
    ->with('success', 'Updated successfully');
}

public function orders()
{
    // 🔼 commandes à traiter
    $pendingOrders = Order::where('status', 'paid')
        ->with('user', 'medication')
        ->get();

    // 🔽 historique
    $historyOrders = Order::whereIn('status', ['ready', 'cancelled'])
        ->with('user', 'medication')
        ->latest()
        ->get();

    return view('pharmacy.orders', compact('pendingOrders', 'historyOrders'));
}


public function confirm($id)
{
    $order = Order::findOrFail($id);

    $order->status = 'ready';
    $order->save();

   return back()->with('success', 'Commande confirmée');
}
public function cancel($id)
{
    $order = Order::findOrFail($id);

    $order->status = 'cancelled';
    $order->save();

    return back()->with('error', 'Commande annulée');
}

}