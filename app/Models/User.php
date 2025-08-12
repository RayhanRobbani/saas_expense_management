<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function app_setting()
    {
        return $this->hasOne(AppSetting::class);
    }

    public function last_subscription()
    {
        return $this->hasOne(Subscription::class)->latest();
    }

    public function factories()
    {
        return $this->hasMany(Factory::class);
    }

    public function product_units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function expense_categories()
    {
        return $this->hasMany(ExpenseCategory::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function employee_salaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    public function employee_salary_payments()
    {
        return $this->hasMany(EmployeeSalaryPayment::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function product_stocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function manufacture_batches()
    {
        return $this->hasMany(ManufactureBatch::class);
    }

    public function manufacture_products()
    {
        return $this->hasMany(ManufactureProduct::class);
    }
}
