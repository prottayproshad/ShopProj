<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['fieldMember', 'deliveryStaff'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(15);
        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }
        $order->load(['items.product', 'fieldMember', 'deliveryStaff']);
        return view('customer.orders.show', compact('order'));
    }
}
