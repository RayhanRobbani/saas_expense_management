<?php

namespace App\Http\Controllers;

use App\Models\ProductUnit;
use Illuminate\Http\Request;

class ProductUnitController extends Controller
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
        $data['product_units'] = ProductUnit::orderBy('name', 'asc')->get();

        return view('product-units.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product-units.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->product_units()->create($request->validate([
            'name' => ['required', 'max:255']
        ]))) {
            return redirect()->route('product-units.index')->with('success', 'Product unit added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductUnit $productUnit)
    {
        $productUnit->delete();

        return redirect()->back()->with('success', 'Product unit deleted successfully!');
    }
}
