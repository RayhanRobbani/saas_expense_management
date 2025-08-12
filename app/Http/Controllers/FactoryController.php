<?php

namespace App\Http\Controllers;

use App\Models\Factory;
use Illuminate\Http\Request;

class FactoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except('index', 'create', 'store');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['factories'] = Factory::orderBy('name', 'asc')->get();

        return view('factories.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('factories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->factories()->create($request->validate([
            'name' => ['required', 'max:255']
        ]))) {
            return redirect()->route('factories.index')->with('success', 'Factory added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Factory $factory)
    {
        $factory->delete();

        return redirect()->back()->with('success', 'Factory deleted successfully!');
    }
}
