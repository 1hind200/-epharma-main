<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Medication;
use App\Http\Controllers\Order;

class ClientController extends Controller
{
    public function index()
    {

        $user = Auth::user();
        return view('client.dashboard', compact('user'));
    }

   public function catalogue(Request $request)
{
    $selected = $request->selected;

    if ($selected) {
        $selectedMed = Medication::with('pharmacy')->find($selected);

        $others = Medication::with('pharmacy')
            ->where('id', '!=', $selected)
            ->get();

        $medications = collect([$selectedMed])->merge($others);
    } else {
        $medications = Medication::with('pharmacy')->get();
    }

    return view('client.catalogue', compact('medications'));
}



    public function search(Request $request)
{
    $search = $request->search;

    $medications = Medication::where('name', 'like', $search . '%')
        ->limit(5)
        ->get();

    return response()->json(
    $medications->map(function($med){
        return [
            'id' => $med->id,
            'name' => $med->name
        ];
    })
);

}
 
public function receiptClient($id)
{
    $order = Order::with('medication', 'user')->findOrFail($id);
$user = auth()->user();
$total = $orders->sum('total_price');


    return view('client.receipt', compact('order', 'total' ));
}

public function receiptLivreur($id)
{
    $order = Order::with('medication', 'user')->findOrFail($id);

    return view('delivery.receipt', compact('order'));
}
//public function receiptLivreur($id){ $order = Order::with('medication', 'user')->findOrFail($id); return view('delivery.receipt', compact('order'));}
  
public function updateProfile(Request $request)
{
    $user = auth()->user();

    $user->update([
        'phone' => $request->phone,
        'address' => $request->address,
    ]);

    return back()->with('success', 'Profil mis a jour');
}

public function profile()
{
    $user = auth()->user();

    $orders = \App\Models\Order::where('client_id', $user->id)
        ->where('status', 'paid')
        ->with('medication')
        ->get();

    $totalOrders = $orders->count();
    $totalSpent = $orders->sum('total_price');
    $lastOrder = $orders->sortByDesc('created_at')->first();

    return view('client.profile', compact(
        'user',
        'orders',
        'totalOrders',
        'totalSpent',
        'lastOrder'
    ));
}
  


}