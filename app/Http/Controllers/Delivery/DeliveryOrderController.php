<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeliveryOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'fieldMember'])
            ->where('assigned_delivery_id', Auth::id())
            ->latest()
            ->paginate(20);
        return view('delivery.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->assigned_delivery_id !== Auth::id()) {
            abort(403);
        }
        $order->load(['customer', 'items.product']);
        return view('delivery.orders.show', compact('order'));
    }

    public function confirmDelivery(Request $request, Order $order)
    {
        if ($order->assigned_delivery_id !== Auth::id()) {
            abort(403);
        }
        if ($order->status === 'delivered') {
            return back()->with('error', 'Order already delivered.');
        }

        $request->validate([
            'verification_method' => 'required|in:otp,fingerprint',
            'otp' => 'required_if:verification_method,otp|nullable|string|size:6',
        ]);

        if ($request->verification_method === 'otp') {
            if (!$order->verifyOtp($request->otp ?? '')) {
                return back()->with('error', 'Invalid or expired OTP.');
            }
        } else {
            $order->update([
                'status' => 'delivered',
                'delivery_confirmed_at' => now(),
                'delivery_verification_method' => 'fingerprint',
                'delivery_otp' => null,
                'otp_expires_at' => null,
            ]);
        }

        $wallet = $order->customer->wallet;
        if ($wallet) {
            DB::transaction(function () use ($order, $wallet) {
                $wallet->deduct(
                    (float) $order->total_coins,
                    'order_payment',
                    'Order',
                    $order->id,
                    'Order #' . $order->order_number,
                    auth()->id()
                );
            });
        }

        return redirect()->route('delivery.dashboard')->with('success', 'Delivery confirmed. Coins deducted from customer wallet.');
    }
}
