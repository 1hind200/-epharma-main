<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
 
class OrderController extends Controller
{
    public function store(Request $request)
    {
        $med = Medication::findOrFail($request->medication_id);

        $order = Order::where('client_id', auth()->id())
                    ->where('medication_id', $med->id)
                    ->where('status', 'pending')
                    ->first();

        if ($order) {
            $order->increment('quantity');
            $order->update([
                'total_price' => $order->quantity * $med->price
            ]);
        } else {
            Order::create([
                'client_id' => auth()->id(),
                'medication_id' => $med->id,
                'quantity' => 1,
                'total_price' => $med->price,
                'status' => 'pending'
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'Commande ajoutée');
    }

        // ✅ NOW it's inside the class
    public function index()
    {
        // 🛒 Panier (not paid yet)
        $pending = Order::where('client_id', auth()->id())
            ->where('status', 'pending')
            ->with('medication')
            ->get();

        // 📦 Historique (already paid)
        $paid = Order::where('client_id', auth()->id())
            ->where('status', 'paid')
            ->with('medication')
            ->get();

        return view('client.orders', compact('pending', 'paid'));
    }
        public function updateQuantity(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($request->action == 'increase') {
            $order->increment('quantity');
        } else {
            if ($order->quantity > 1) {
                $order->decrement('quantity');
            }
        }

        $order->update([
            'total_price' => $order->quantity * $order->medication->price
        ]);

        return back();
    }
    public function checkout()
    {
        Order::where('client_id', auth()->id())
            ->where('status', 'pending')
            ->update(['status' => 'paid']);
    
        return back()->with('success', 'Paiement effectué');
    }
}