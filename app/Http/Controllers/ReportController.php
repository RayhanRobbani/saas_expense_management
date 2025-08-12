<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalaryPayment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Factory;
use App\Models\OpeningBalance;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily_stock_report(Request $request)
    {
        $date = $request->date ? $request->date : now()->format('Y-m-d');
        $query = Product::query()->with(['product_stocks' => function ($query) use ($date) {
            $query->whereDate('date', $date);
        }])->withSum([
            'product_stocks as stock' => function ($query) use ($date) {
                $query->whereDate('date', '<=', $date);
            }
        ], 'quantity')->orderBy('name', 'asc');

        if ($request->has('factory_id') && $request->factory_id != null) {
            $query->where('factory_id', $request->factory_id);
        }

        return view('reports.daily_stock_report', [
            'products' => $query->get(),
            'factories' => Factory::orderBy('name', 'asc')->get(),
            'date' => $date,
            'factory_id' => $request->factory_id
        ]);
    }

    public function total_stock_report(Request $request)
    {
        $start_date = $request->date_from ?? now()->startOfMonth();
        $end_date = $request->date_to ?? now()->endOfMonth();

        $query = Product::query()->with(['product_stocks' => function ($query) use ($start_date, $end_date) {
            $query->whereBetween('date', [$start_date, $end_date]);
        }])->withSum([
            'product_stocks as stock' => function ($query) use ($start_date, $end_date) {
                $query->whereBetween('date', [$start_date, $end_date]);
            }
        ], 'quantity')->orderBy('name', 'asc');

        if ($request->has('factory_id') && $request->factory_id != null) {
            $query->where('factory_id', $request->factory_id);
        }

        return view('reports.total_stock_report', [
            'products' => $query->get(),
            'factories' => Factory::orderBy('name', 'asc')->get(),
            'filter_date_from' => $request->date_from,
            'filter_date_to' => $request->date_to,
            'factory_id' => $request->factory_id
        ]);
    }

    public function daily_expense_report(Request $request)
    {
        $date = $request->date ? $request->date : now()->format('Y-m-d');
        $query = Expense::query()->whereDate('date', $date)->latest();

        if ($request->has('factory_id') && $request->factory_id != null) {
            $query->where('factory_id', $request->factory_id);
        }

        $query_salary = EmployeeSalaryPayment::query()->whereDate('date', $date)->latest();
        if ($request->has('factory_id') && $request->factory_id != null) {
            $query_salary->where('factory_id', $request->factory_id);
        }

        return view('reports.daily_expense_report', [
            'expenses' => $query->get(),
            'salaries' => $query_salary->get(),
            'factories' => Factory::orderBy('name', 'asc')->get(),
            'date' => $date,
            'amount' => OpeningBalance::whereDate('date', $date)->value('amount') ?? 0,
            'factory_id' => $request->factory_id
        ]);
    }

    public function total_expense_report(Request $request)
    {
        $start_date = $request->date_from ?? now()->startOfMonth();
        $end_date = $request->date_to ?? now()->endOfMonth();
        $query = Expense::query()->whereBetween('date', [$start_date, $end_date])->latest();

        if ($request->has('factory_id') && $request->factory_id != null) {
            $query->where('factory_id', $request->factory_id);
        }

        if ($request->has('expense_category_id') && $request->expense_category_id != null) {
            $query->where('expense_category_id', $request->expense_category_id);
        }

        $query_salary = EmployeeSalaryPayment::query()->whereBetween('date', [$start_date, $end_date])->latest();
        if ($request->has('factory_id') && $request->factory_id != null) {
            $query_salary->where('factory_id', $request->factory_id);
        }

        return view('reports.total_expense_report', [
            'expenses' => $query->get(),
            'salaries' => $query_salary->get(),
            'factories' => Factory::orderBy('name', 'asc')->get(),
            'expense_categories' => ExpenseCategory::orderBy('name', 'asc')->get(),
            'filter_date_from' => $request->date_from,
            'filter_date_to' => $request->date_to,
            'factory_id' => $request->factory_id,
            'expense_category_id' => $request->expense_category_id
        ]);
    }
}
