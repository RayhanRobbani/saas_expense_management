<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryPayment;
use Illuminate\Http\Request;

class EmployeeSalaryController extends Controller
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
        if (now()->day <= 15) {
            $start_date = now()->startOfMonth();
            $end_date = now()->startOfMonth()->addDays(14);
        } else {
            $start_date = now()->startOfMonth()->addDays(15);
            $end_date = now()->endOfMonth();
        }

        return view('employee-salaries.index', [
            'employee_salaries' => EmployeeSalary::where('factory_id', factory_id())->whereBetween('created_at', [$start_date, $end_date])->latest()->get(),
            'employees' => Employee::where('factory_id', factory_id())->orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => ['required', 'integer'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'integer'],
            'bonus' => ['nullable', 'integer']
        ]);

        try {
            if (now()->day <= 15) {
                $start_date = now()->startOfMonth();
                $end_date = now()->startOfMonth()->addDays(14);
            } else {
                $start_date = now()->startOfMonth()->addDays(15);
                $end_date = now()->endOfMonth();
            }

            $employee_salary = EmployeeSalary::where('factory_id', factory_id())->where('employee_id', $request->employee_id)->whereBetween('created_at', [$start_date, $end_date])->first();
            if (!$employee_salary) {
                $employee_salary = $request->user()->employee_salaries()->create([
                    'factory_id' => factory_id(),
                    'employee_id' => $request->employee_id,
                    'amount' => Employee::where('id', $request->employee_id)->value('salary')
                ]);

                $last_voucher_number = EmployeeSalaryPayment::latest()->value('voucher_number');
                $voucher_number = (int) substr($last_voucher_number, 7) + 1;

                if ($request->type == 'Salary' || $request->type == 'Advance') {
                    $request->user()->employee_salary_payments()->create([
                        'factory_id' => factory_id(),
                        'employee_id' => $request->employee_id,
                        'employee_salary_id' => $employee_salary->id,
                        'date' => $request->date,
                        'type' => $request->type,
                        'amount' => $request->amount,
                        'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'SV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
                    ]);
                } elseif ($request->type == 'Bonus') {
                    $request->user()->employee_salary_payments()->create([
                        'factory_id' => factory_id(),
                        'employee_id' => $request->employee_id,
                        'employee_salary_id' => $employee_salary->id,
                        'date' => $request->date,
                        'type' => 'Salary',
                        'amount' => $request->amount,
                        'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'SV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
                    ]);

                    $request->user()->employee_salary_payments()->create([
                        'factory_id' => factory_id(),
                        'employee_id' => $request->employee_id,
                        'employee_salary_id' => $employee_salary->id,
                        'date' => $request->date,
                        'type' => $request->type,
                        'amount' => $request->bonus,
                        'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'SV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
                    ]);
                }
            } else {
                $last_voucher_number = EmployeeSalaryPayment::latest()->value('voucher_number');
                $voucher_number = (int) substr($last_voucher_number, 7) + 1;

                if ($request->type == 'Salary' || $request->type == 'Advance') {
                    $request->user()->employee_salary_payments()->create([
                        'factory_id' => factory_id(),
                        'employee_id' => $request->employee_id,
                        'employee_salary_id' => $employee_salary->id,
                        'date' => $request->date,
                        'type' => $request->type,
                        'amount' => $request->amount,
                        'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'SV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
                    ]);
                } elseif ($request->type == 'Bonus') {
                    $request->user()->employee_salary_payments()->create([
                        'factory_id' => factory_id(),
                        'employee_id' => $request->employee_id,
                        'employee_salary_id' => $employee_salary->id,
                        'date' => $request->date,
                        'type' => $request->type,
                        'amount' => $request->bonus,
                        'voucher_number' => $request->voucher_type == 'Payment' ? 'PV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT) : 'SV#' . date('Y') . str_pad($voucher_number, 6, '0', STR_PAD_LEFT),
                    ]);
                }
            }


            return back()->with('success', 'Salary payment added successfully!');
        } catch (\Throwable $th) {
            return back()->with('error', 'Something went wrong, please try again!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeSalary $employeeSalary)
    {
        //
    }
}
