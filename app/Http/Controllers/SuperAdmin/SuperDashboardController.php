<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Loan;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'areas' => Area::count(),
            'users' => User::where('role', '!=', 'super_admin')->count(),
            'orders_today' => Order::whereDate('order_date', today())->whereNotIn('status', ['cancelled'])->count(),
            'orders_total' => Order::whereNotIn('status', ['cancelled'])->count(),
            'revenue_today' => (float) Order::whereDate('order_date', today())->where('status', 'delivered')->sum('total_coins'),
            'revenue_total' => (float) Order::where('status', 'delivered')->sum('total_coins'),
            'loans_pending' => Loan::where('status', 'pending')->count(),
            'loans_active' => Loan::where('status', 'active')->count(),
        ];

        $recentOrders = Order::with(['customer', 'area'])->latest()->take(10)->get();
        $areaSummary = Order::select('area_id', DB::raw('count(*) as total'), DB::raw('sum(total_coins) as coins'))
            ->whereNotIn('status', ['cancelled'])
            ->groupBy('area_id')
            ->with('area')
            ->get();

        return view('super.dashboard', compact('stats', 'recentOrders', 'areaSummary'));
    }
}
