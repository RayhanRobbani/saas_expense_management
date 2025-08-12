<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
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
        return view('employees.index', [
            'employees' => Employee::where('factory_id', factory_id())->orderBy('name', 'asc')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:14'],
            'salary' => ['required', 'integer']
        ]);

        if ($request->user()->employees()->create([
            'factory_id' => factory_id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'salary' => $request->salary
        ])) {
            return back()->with('success', 'Employee added successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return $employee;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:14'],
            'salary' => ['required', 'integer']
        ]);

        if ($employee->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'salary' => $request->salary
        ])) {
            return back()->with('success', 'Employee updated successfully!');
        }

        return back()->with('error', 'Something went wrong, please try again!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return back()->with('success', 'Employee deleted successfully!');
    }
}
