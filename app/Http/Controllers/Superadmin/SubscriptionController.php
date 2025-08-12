<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['subscriptions'] = Subscription::all();

        return view('superadmin.subscription.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(User $business)
    {
        $data['business'] = $business;

        return view('superadmin.subscription.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'payment_status' => 'required',
            'payment_amount' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        $subscription = Subscription::create([
            'user_id' => $request->user_id,
            'payment_status' => $request->payment_status,
            'payment_amount' => $request->payment_amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'note' => $request->note
        ]);

        if ($subscription) {
            return redirect()->route('superadmin.subscription.index')->with('success', 'Subscription added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subscription $subscription)
    {
        $data['subscription'] = $subscription;

        return view('superadmin.subscription.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'payment_status' => 'required',
            'payment_amount' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        if ($subscription->update([
            'payment_status' => $request->payment_status,
            'payment_amount' => $request->payment_amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ])) {
            return redirect()->route('superadmin.subscription.index')->with('success', 'Subscription updated successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }
}
