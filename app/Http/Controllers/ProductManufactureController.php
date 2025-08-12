<?php

namespace App\Http\Controllers;

use App\Models\ManufactureBatch;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductManufactureController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except('index', 'create', 'store');
        $this->middleware('subscription')->except('index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('product-manufactures.index', [
            'manufacture_batches' => ManufactureBatch::where('factory_id', factory_id())->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product-manufactures.create', [
            'product_ingredients' => Product::where('factory_id', factory_id())->where('type', 'Raw Material')->get(),
            'product_ends' => Product::where('factory_id', factory_id())->where('type', 'Finished Good')->get(),
            'product_bys' => Product::where('factory_id', factory_id())->where('type', 'By-Product')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $manufacture_batch = $request->user()->manufacture_batches()->create([
            'factory_id' => factory_id(),
        ]);

        foreach ($request->ingredient_products as $ingredient_product) {
            $product_stock = $request->user()->product_stocks()->create([
                'factory_id' => factory_id(),
                'product_id' => $ingredient_product['product_id'],
                'change_type' => 'Processed',
                'quantity' => $ingredient_product['quantity'] * -1
            ]);

            $request->user()->manufacture_products()->create([
                'factory_id' => factory_id(),
                'manufacture_batch_id' => $manufacture_batch->id,
                'product_stock_id' => $product_stock->id
            ]);
        }

        foreach ($request->end_products as $end_product) {
            $product_stock = $request->user()->product_stocks()->create([
                'factory_id' => factory_id(),
                'product_id' => $end_product['product_id'],
                'change_type' => 'Processed',
                'quantity' => $end_product['quantity']
            ]);

            $request->user()->manufacture_products()->create([
                'factory_id' => factory_id(),
                'manufacture_batch_id' => $manufacture_batch->id,
                'product_stock_id' => $product_stock->id
            ]);
        }

        foreach ($request->by_products as $by_product) {
            if (isset($by_product['product_id'])) {
                $product_stock = $request->user()->product_stocks()->create([
                    'factory_id' => factory_id(),
                    'product_id' => $by_product['product_id'],
                    'change_type' => 'Processed',
                    'quantity' => $by_product['quantity']
                ]);

                $request->user()->manufacture_products()->create([
                    'factory_id' => factory_id(),
                    'manufacture_batch_id' => $manufacture_batch->id,
                    'product_stock_id' => $product_stock->id
                ]);
            }
        }

        return redirect()->route('manufacture-batches.index')->with('success', 'Product Manufacturing Batch added successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufactureBatch $manufacture_batch)
    {
        foreach ($manufacture_batch->manufacture_products as $manufacture_product) {
            $manufacture_product->product_stock->delete();
        }
        $manufacture_batch->delete();

        return back()->with('success', 'Product Manufacturing Batch deleted successfully!');
    }
}
