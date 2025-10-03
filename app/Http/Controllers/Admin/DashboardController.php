<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $customer = User::count();
        $Revenue = Transaction::sum('total_price');
        $Transaction = Transaction::count();
        return view('pages.admin.dashboard', [
            'customer' => $customer,
            'Revenue'=> $Revenue,
            'Transaction'=> $Transaction
        ]);
    }
}
