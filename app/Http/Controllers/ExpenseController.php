<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except('index', 'create', 'store');
        $this->middleware('subscription')->except('index', 'print_voucher');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $start_date = $request->date_from ?? now()->startOfMonth();
        $end_date = $request->date_to ?? now()->endOfMonth();

        return view('expenses.index', [
            'filter_date_from' => $request->date_from,
            'filter_date_to' => $request->date_to,
            'expenses' => Expense::where('factory_id', factory_id())->whereBetween('date', [$start_date, $end_date])->latest()->get(),
            'expense_categories' => ExpenseCategory::orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date'],
            'expense_category_id' => ['required', 'integer'],
            'voucher_type' => ['required', 'string'],
            'amount' => ['required', 'integer'],
            'additional_note' => ['nullable', 'string', 'max:255']
        ]);

        $last_voucher_number = Expense::where('voucher_type', $request->voucher_type)->latest()->value('voucher_number');
        $voucher_number = (int) substr($last_voucher_number, 7) + 1;

        if ($request->user()->expenses()->create([
            'factory_id' => factory_id(),
            'expense_category_id' => $request->expense_category_id,
            'voucher_type' => $request->voucher_type,
            'date' => $request->date,
            'amount' => $request->voucher_type == 'Payment' ? -$request->amount : $request->amount,
            'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'RV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
            'additional_note' => $request->additional_note
        ])) {
            return back()->with('success', 'Expense added successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        return $expense;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'date' => ['required', 'date'],
            'expense_category_id' => ['required', 'integer'],
            'voucher_type' => ['required', 'string'],
            'amount' => ['required', 'integer'],
            'additional_note' => ['nullable', 'string', 'max:255']
        ]);

        if ($expense->update([
            'expense_category_id' => $request->expense_category_id,
            'voucher_type' => $request->voucher_type,
            'date' => $request->date,
            'amount' => $request->voucher_type == 'Payment' ? -$request->amount : $request->amount,
            'additional_note' => $request->additional_note
        ])) {
            return back()->with('success', 'Expense updated successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Expense deleted successfully!');
    }

    public function print_voucher(Expense $expense)
    {
        return view('expenses.voucher', [
            'expense' => $expense
        ]);
    }
}
