<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BusinessController extends Controller
{
    public function index()
    {
        $data['businesses'] = User::whereNot('id', auth()->id())->get();

        return view('superadmin.business.index', $data);
    }

    public function create()
    {
        return view('superadmin.business.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|max:255',
            'business_location' => 'required|max:255',
            'owner_name' => 'required|max:255',
            'owner_contact' => 'required|max:255',
            'email' => 'required|lowercase|email|unique:users|max:255',
            'username' => 'required|lowercase|unique:users|max:255',
            'password' => 'required|max:255',
        ]);

        $business = User::create([
            'business_name' => $request->business_name,
            'business_location' => $request->business_location,
            'owner_name' => $request->owner_name,
            'owner_contact' => $request->owner_contact,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'password_text' => $request->password
        ]);

        if ($business) {
            $business->assignRole('admin');

            AppSetting::create([
                'user_id' => $business->id
            ]);

            return redirect()->route('superadmin.business.index')->with('success', 'Business added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    public function edit(User $business)
    {
        $data['business'] = $business;

        return view('superadmin.business.edit', $data);
    }

    public function update(Request $request, User $business)
    {
        $request->validate([
            'business_name' => 'required|max:255',
            'business_location' => 'required|max:255',
            'owner_name' => 'required|max:255',
            'owner_contact' => 'required|max:255',
            'email' => 'required|lowercase|email|unique:users,email,' . $business->id . '|max:255',
            'username' => 'required|lowercase|unique:users,username,' . $business->id . '|max:255',
            'password' => 'required|max:255',
        ]);

        if ($business->update([
            'business_name' => $request->business_name,
            'business_location' => $request->business_location,
            'owner_name' => $request->owner_name,
            'owner_contact' => $request->owner_contact,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'password_text' => $request->password
        ])) {
            return redirect()->route('superadmin.business.index')->with('success', 'Business updated successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }
}
