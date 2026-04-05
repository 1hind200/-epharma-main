<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Delivery;
use App\Notifications\OrderOnTheWayNotification;
class DeliveryController extends Controller
{
   
 public function index()
{
     auth()->user()->unreadNotifications->markAsRead();
    // 🟢 1. Commandes disponibles (pas encore acceptées)
    $orders = Order::where('status', 'ready')
        ->whereDoesntHave('delivery')
        ->with('medication','user')
        ->get();

    // 🟡 2. Mes livraisons EN COURS (IMPORTANT)
    $activeDeliveries = Delivery::where('livreur_id', auth()->id())
        ->whereIn('status', ['accepted', 'en_route'])
        ->with('order.medication', 'order.user')
        ->get();

    // 🔵 3. Historique (terminées seulement)
    $historyDeliveries = Delivery::where('livreur_id', auth()->id())
        ->where('status', 'delivered')
        ->with('order.medication', 'order.user')
        ->get();

    return view('delivery.dashboard', compact(
        'orders',
        'activeDeliveries',
        'historyDeliveries'
    ));
}



 public function accept($id)
{
    $order = \App\Models\Order::findOrFail($id);

    \App\Models\Delivery::create([
        'order_id' => $order->id,
        'livreur_id' => auth()->id(),
        'status' => 'accepted'
    ]);

    return redirect()->route('delivery.receipt', $order->id)
        ->with('success', '✔ Livraison acceptée');
}


public function start($id)
{
    $delivery = Delivery::findOrFail($id);

    $delivery->status = 'en_route';
    $delivery->save();

    // 🔔 NOTIFY CLIENT
    $client = $delivery->order->user;
    $client->notify(new OrderOnTheWayNotification($delivery->order));

    return redirect()->route('delivery.status');
}
public function done($id)
{
    $delivery = Delivery::findOrFail($id);

    $delivery->status = 'delivered';
    $delivery->save();

    return redirect()->route('delivery.status')
        ->with('success', '✅ Livraison terminée');
}
public function status()
{
    $myDeliveries = Delivery::where('livreur_id', auth()->id())
        ->with('order.medication', 'order.user')
        ->latest()
        ->get();

    return view('delivery.status', compact('myDeliveries'));
}

}

