<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Http\Request;

class ProductStockController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except('index', 'create', 'store');
        $this->middleware('subscription')->except('index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $date = $request->date ? $request->date : now()->format('Y-m-d');
        $query = ProductStock::query()->whereDate('date', $date)->orderBy('date', 'desc');

        return view('product-stocks.index', [
            'product_stocks' => $query->where('factory_id', factory_id())->latest()->get(),
            'products' => Product::where('factory_id', factory_id())->orderBy('name', 'asc')->get(),
            'date' => $date
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
            'product_id' => ['required', 'integer'],
            'change_type' => ['required', 'string'],
            'quantity' => ['required', 'integer'],
        ]);

        if ($request->user()->product_stocks()->create([
            'factory_id' => factory_id(),
            'date' => $request->date,
            'product_id' => $request->product_id,
            'change_type' => $request->change_type,
            'quantity' => ($request->change_type == 'Purchased' || $request->change_type == 'Processed' || $request->change_type == 'Surplus' || $request->change_type == 'Sales Return') ? $request->quantity : $request->quantity * -1
        ])) {
            return back()->with('success', 'Product stock added successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductStock $productStock)
    {
        return $productStock;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductStock $productStock)
    {
        $request->validate([
            'date' => ['required', 'date'],
            'product_id' => ['required', 'integer'],
            'change_type' => ['required', 'string'],
            'quantity' => ['required', 'integer'],
        ]);

        if ($productStock->update([
            'date' => $request->date,
            'product_id' => $request->product_id,
            'change_type' => $request->change_type,
            'quantity' => ($request->change_type == 'Purchased' || $request->change_type == 'Processed' || $request->change_type == 'Surplus' || $request->change_type == 'Sales Return') ? $request->quantity : $request->quantity * -1
        ])) {
            return back()->with('success', 'Product stock updated successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductStock $productStock)
    {
        $productStock->delete();

        return back()->with('success', 'Product stock deleted successfully!');
    }
}
