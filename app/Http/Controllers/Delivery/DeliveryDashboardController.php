<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DeliveryDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $assigned = Order::with('customer')
            ->where('assigned_delivery_id', $user->id)
            ->whereIn('status', ['ready', 'out_for_delivery'])
            ->orderBy('order_date')
            ->get();
        $deliveredToday = Order::where('assigned_delivery_id', $user->id)
            ->whereDate('delivery_confirmed_at', today())
            ->where('status', 'delivered')
            ->count();
        return view('delivery.dashboard', compact('assigned', 'deliveredToday'));
    }
}
