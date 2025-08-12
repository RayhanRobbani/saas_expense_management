<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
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
        $data['expense_categories'] = ExpenseCategory::orderBy('name', 'asc')->get();

        return view('expense-categories.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('expense-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->expense_categories()->create($request->validate([
            'name' => ['required', 'max:255']
        ]))) {
            return redirect()->route('expense-categories.index')->with('success', 'Expense category added successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        $data['expenseCategory'] = $expenseCategory;

        return view('expense-categories.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $request->validate([
            'name' => ['required', 'max:255']
        ]);

        if ($expenseCategory->update([
            'name' => $request->name
        ])) {
            return redirect()->route('expense-categories.index')->with('success', 'Expense category updated successfully!');
        }

        return redirect()->back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->delete();

        return redirect()->back()->with('success', 'Expense category deleted successfully!');
    }
}
