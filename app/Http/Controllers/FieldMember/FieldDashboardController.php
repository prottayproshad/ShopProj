<?php

namespace App\Http\Controllers\FieldMember;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class FieldDashboardController extends Controller
{
    public function index()
    {
        $member = Auth::user();
        $ordersToday = Order::where('field_member_id', $member->id)
            ->whereDate('order_date', today())
            ->whereNotIn('status', ['cancelled'])
            ->count();
        $recentOrders = Order::with('customer')
            ->where('field_member_id', $member->id)
            ->latest()
            ->take(10)
            ->get();
        $customers = $member->area ? $member->area->customers()->get() : collect();
        return view('field.dashboard', compact('ordersToday', 'recentOrders', 'customers'));
    }
}
