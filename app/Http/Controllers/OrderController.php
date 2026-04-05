<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Medication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\NewOrderNotification;
 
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

        return back()->with('success', 'Commande ajoutée au panier');
    }

        // ✅ NOW it's inside the class
    public function index()
    {
         // 🔔 MARK CLIENT NOTIFICATIONS AS READ
    auth()->user()->unreadNotifications->markAsRead();
        // 🛒 Panier (not paid yet)
        $pending = Order::where('client_id', auth()->id())
            ->where('status', 'pending')
            ->with('medication')
            ->get();

        // 📦 Historique (already paid)
        $paid = Order::where('client_id', auth()->id())
            ->where('status', '!=', 'pending')
            ->with('medication')
            ->latest()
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
    
  public function destroy($id)
{
    $order = Order::findOrFail($id);

    // تأكد أنه ديال نفس user
    if ($order->client_id != auth()->id()) {
        abort(403);
    }

    $order->delete();

    return back()->with('success', 'Commande supprimée');
}
public function checkout()
{
    
    $orders = \App\Models\Order::where('client_id', auth()->id())
        ->where('status', 'pending')
        ->get();
 if ($orders->isEmpty()) {
        return back()->with('error', 'Aucune commande à payer');
    }
$time = now(); // 👈 هنا زدناها

foreach ($orders as $order) {
    $order->status = 'paid';
    $order->updated_at = $time;
    $order->save();

    // 🔔 SEND NOTIFICATION TO PHARMACIEN
    $pharmaciens = User::where('role', 'pharmacie')->get();

    foreach ($pharmaciens as $pharmacien) {
        $pharmacien->notify(new NewOrderNotification($order));
    }
}

    
$lastOrder = $orders->last();


return redirect()->route('client.receipt', $lastOrder->id);
}
    
    public function checkoutPage()
    {
        
      $orders = Order::where('client_id', auth()->id())
            ->where('status', 'pending')
            ->with('medication')
            ->get();
    

        return view ('client.checkout', compact('orders'));
    }



  public function receiptClient($id){

    // نجيب آخر وقت ديال paiement
    $lastOrder = Order::findOrFail($id);

    $time = $lastOrder->updated_at;

    // نجيب غير orders ديال نفس الوقت
    $orders = Order::where('client_id', auth()->id())
        ->where('status', 'paid')
        ->where('updated_at', $time)
        ->with('medication', 'user')
        ->get();

    return view('client.receipt', compact('orders'));
}
    public function receiptLivreur($id){
$order = Order::with('medication')->findOrFail($id);
return view('delivery.receipt', compact('order'));
    }



            
 public function livreurOrders()
{
    $orders = Order::where('status', 'ready')
        ->whereDoesntHave('delivery')
        ->with('medication','user')
        ->get();

    return view('delivery.orders', compact('orders'));
}
}