<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Http\Request;

class ProductController extends Controller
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
        return view('products.index', [
            'products' => Product::where('factory_id', factory_id())->orderBy('name', 'asc')->get(),
            'product_units' => ProductUnit::orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_unit_id' => ['required', 'integer'],
            'type' => ['required', 'string']
        ]);

        if ($request->user()->products()->create([
            'factory_id' => factory_id(),
            'name' => $request->name,
            'product_unit_id' => $request->product_unit_id,
            'type' => $request->type
        ])) {
            return back()->with('success', 'Product added successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return $product;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_unit_id' => ['required', 'integer'],
            'type' => ['required', 'string']
        ]);

        if ($product->update([
            'name' => $request->name,
            'product_unit_id' => $request->product_unit_id,
            'type' => $request->type
        ])) {
            return back()->with('success', 'Product updated successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }
}
