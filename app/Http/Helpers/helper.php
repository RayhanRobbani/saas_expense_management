<?php

use App\Models\EmployeeSalary;
use App\Models\EmployeeSalaryPayment;
use Illuminate\Contracts\Database\Eloquent\Builder;

function business_id()
{
    if (auth()->user()->hasRole('admin')) {
        return auth()->id();
    } else {
        return auth()->user()->created_by;
    }
}

function factory_id()
{
    return session()->get('factory_id');
}

function factory_name()
{
    return session()->get('factory_name');
}

function amountInWords($amount)
{
    $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
    return ucfirst($formatter->format($amount));
}
