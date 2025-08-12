<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function employee_salaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    public function employee_salary_payments()
    {
        return $this->hasMany(EmployeeSalaryPayment::class);
    }
}
