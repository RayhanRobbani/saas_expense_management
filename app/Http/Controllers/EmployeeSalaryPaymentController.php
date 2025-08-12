<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalaryPayment;
use Illuminate\Http\Request;

class EmployeeSalaryPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except('index', 'create', 'store');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $start_date = $request->date_from ?? now()->startOfMonth();
        $end_date = $request->date_to ?? now()->endOfMonth();

        return view('employee-salary-payments.index', [
            'filter_date_from' => $request->date_from,
            'filter_date_to' => $request->date_to,
            'employee_salary_payments' => EmployeeSalaryPayment::where('factory_id', factory_id())->whereBetween('date', [$start_date, $end_date])->latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeSalaryPayment $employeeSalaryPayment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeSalaryPayment $employeeSalaryPayment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeSalaryPayment $employeeSalaryPayment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeSalaryPayment $employeeSalaryPayment)
    {
        $employeeSalaryPayment->delete();

        return back()->with('success', 'Employee salary payment deleted successfully!');
    }

    public function print_voucher(EmployeeSalaryPayment $employeeSalaryPayment)
    {
        return view('employee-salary-payments.voucher', [
            'employeeSalaryPayment' => $employeeSalaryPayment
        ]);
    }
}
