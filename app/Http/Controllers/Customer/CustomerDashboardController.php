<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        $recentOrders = Order::where('customer_id', $user->id)->latest()->take(10)->get();
        $activeLoans = $user->loans()->whereIn('status', ['pending', 'active'])->get();
        return view('customer.dashboard', compact('wallet', 'recentOrders', 'activeLoans'));
    }
}
