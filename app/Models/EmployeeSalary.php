<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function employee()
    {
        return $this->BelongsTo(Employee::class);
    }

    public function employee_salary_payments()
    {
        return $this->hasMany(EmployeeSalaryPayment::class);
    }
}
