<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'fieldMember', 'deliveryStaff'])
            ->where('area_id', Auth::user()->area_id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('order_date', $request->date);
        }
        $orders = $query->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeArea($order);
        $order->load(['customer', 'fieldMember', 'deliveryStaff', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeArea($order);
        $request->validate(['status' => 'required|in:confirmed,preparing,ready,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated.');
    }

    public function assignDelivery(Request $request, Order $order)
    {
        $this->authorizeArea($order);
        $request->validate([
            'assigned_delivery_id' => 'required|exists:users,id',
        ]);
        $delivery = User::findOrFail($request->assigned_delivery_id);
        if ($delivery->role !== 'delivery_staff' || $delivery->area_id !== Auth::user()->area_id) {
            return back()->with('error', 'Invalid delivery staff.');
        }
        $order->update([
            'assigned_delivery_id' => $delivery->id,
            'status' => 'ready',
        ]);
        return back()->with('success', 'Delivery assigned.');
    }

    public function generateOtp(Order $order)
    {
        $this->authorizeArea($order);
        if ($order->status !== 'ready' && $order->status !== 'out_for_delivery') {
            return back()->with('error', 'Order must be ready or out for delivery.');
        }
        $otp = $order->generateDeliveryOtp();
        $order->update(['status' => 'out_for_delivery']);
        return back()->with('success', 'OTP generated: ' . $otp . ' (valid 15 min). Share with delivery staff.');
    }

    protected function authorizeArea(Order $order): void
    {
        if ($order->area_id !== Auth::user()->area_id) {
            abort(403);
        }
    }
}
