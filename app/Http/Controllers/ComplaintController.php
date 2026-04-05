<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\NewComplaintNotification;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        $complaint = Complaint::create([
            'client_id' => auth()->id(),
            'order_id' => $request->order_id,
            'message' => $request->message,
            'type' => $request->type,
        ]);

        // 🔔 NOTIFY PHARMACY
        $pharmaciens = User::where('role', 'pharmacie')->get();

        foreach ($pharmaciens as $pharmacien) {
            $pharmacien->notify(new NewComplaintNotification($complaint));
        }

        return back()->with('success', 'Réclamation envoyée');
    }

    public function index()
{
    auth()->user()->unreadNotifications->markAsRead();

    $complaints = Complaint::with('client')->latest()->get();

    return view('pharmacy.complaints', compact('complaints'));
}
}