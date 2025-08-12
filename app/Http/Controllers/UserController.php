<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
        $this->middleware('subscription')->except('index', 'show');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['users'] = User::where('created_by', business_id())->orderBy('username', 'asc')->get();

        return view('users.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required'
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'password_text' => $request->password,
            'business_name' => auth()->user()->business_name,
            'business_location' => auth()->user()->business_location,
            'created_by' => business_id(),
        ]);

        if ($user) {
            $user->assignRole('user');

            AppSetting::create([
                'user_id' => $user->id
            ]);

            return redirect()->route('users.index')->with('success', 'User added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $data['user'] = $user;

        return view('users.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'nullable'
        ]);

        if ($user->update([
            'username' => $request->username,
            'password' => $request->password ? Hash::make($request->password) : Hash::make($user->password_text),
            'password_text' => $request->password ? $request->password : $user->password_text
        ])) {
            return redirect()->route('users.index')->with('success', 'User updated successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }
}
