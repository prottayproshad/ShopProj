<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $areaId = $user->area_id;

        $stats = [
            'orders_today' => Order::where('area_id', $areaId)->whereDate('order_date', today())->whereNotIn('status', ['cancelled'])->count(),
            'orders_pending' => Order::where('area_id', $areaId)->whereIn('status', ['pending', 'confirmed'])->count(),
            'orders_preparing' => Order::where('area_id', $areaId)->whereIn('status', ['preparing', 'ready'])->count(),
            'orders_delivered_today' => Order::where('area_id', $areaId)->whereDate('delivery_confirmed_at', today())->where('status', 'delivered')->count(),
        ];

        $recentOrders = Order::with(['customer', 'fieldMember'])
            ->where('area_id', $areaId)
            ->latest()
            ->take(15)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
