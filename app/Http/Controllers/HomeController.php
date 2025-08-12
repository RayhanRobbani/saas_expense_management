<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\AppSetting;
use App\Models\Business;
use App\Models\Craftsman;
use App\Models\Employee;
use App\Models\EmployeeSalaryPayment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Factory;
use App\Models\GoldExchange;
use App\Models\Product;
use App\Models\ProductPayment;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        // $data['total_users'] = User::where('created_by', business_id())->count();
        // $data['total_craftsmen'] = Craftsman::count();
        // $data['total_gole_exchanges'] = GoldExchange::count();
        // $data['gold_exchanges'] = GoldExchange::latest()->limit(3)->get();
        // $data['product_deliveries'] = GoldExchange::whereYear('product_delivery_date', now()->format('Y'))->whereMonth('product_delivery_date', now()->format('m'))->whereDay('product_delivery_date', now()->format('d'))->latest()->limit(3)->get();

        $data['factories'] = Factory::orderBy('name', 'asc')->get();

        return view('dashboard', $data);
    }


    public function factory_dashboard(Request $request, Factory $factory)
    {
        $request->session()->put('factory_id', $factory->id);
        $request->session()->put('factory_name', $factory->name);
        
        return view('factory-dashboard', [
            'total_employees' => Employee::where('factory_id', factory_id())->count(),
            'total_products' => Product::where('factory_id', factory_id())->count(),
            'total_expense' => Expense::where('factory_id', factory_id())->sum('amount')
        ]);
    }

    // public function change_password()
    // {
    //     return view('auth.change-password');
    // }

    // public function check_subscription()
    // {
    //     $user = User::find(business_id());
    //     if (!$user->last_subscription) {
    //         $days = 0;
    //     } else {
    //         $date_diff =
    //             strtotime($user->last_subscription->end_date) - strtotime(now());
    //         $days = ceil($date_diff / (60 * 60 * 24));
    //     }

    //     return response()->json([
    //         'days' => $days
    //     ]);
    // }

    // public function disguise()
    // {
    //     User::find(business_id())->increment('id', 10000);
    //     User::where('created_by', business_id())->increment('created_by', 10000);
    //     AppSetting::increment('user_id', 10000);
    // }
}
