<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewDeliveryNotification;
 use App\Models\Complaint;

class PharmacyController extends Controller
{
  

public function index()
{
    $user = Auth::user();

    $complaints = Complaint::with('client')
        ->latest()
        ->take(5) // only last 5 (clean UI)
        ->get();

    return view('pharmacy.dashboard', compact('user', 'complaints'));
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
    // 🔔 MARK NOTIFICATIONS AS READ
    auth()->user()->unreadNotifications->markAsRead();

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

    // 🔔 NOTIFY LIVREURS
    $livreurs = User::where('role', 'livreur')->get();

    foreach ($livreurs as $livreur) {
        $livreur->notify(new NewDeliveryNotification($order));
    }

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