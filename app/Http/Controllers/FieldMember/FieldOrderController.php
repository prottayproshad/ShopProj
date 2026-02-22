<?php

namespace App\Http\Controllers\FieldMember;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FieldOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')
            ->where('field_member_id', Auth::id())
            ->latest()
            ->paginate(20);
        return view('field.orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $customerId = $request->get('customer_id');
        $customer = null;
        if ($customerId) {
            $customer = \App\Models\User::where('id', $customerId)
                ->where('role', 'customer')
                ->where('area_id', Auth::user()->area_id)
                ->firstOrFail();
        }
        $products = Product::where('is_active', true)->with('category')->orderBy('category_id')->get()->groupBy('category_id');
        $categories = \App\Models\ProductCategory::orderBy('sort_order')->get();
        $customers = Auth::user()->area ? Auth::user()->area->customers()->get() : collect();
        return view('field.orders.create', compact('products', 'categories', 'customers', 'customer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'delivery_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'nullable|numeric|min:0',
        ]);

        $customer = \App\Models\User::findOrFail($request->customer_id);
        if ($customer->role !== 'customer' || $customer->area_id !== Auth::user()->area_id) {
            return back()->with('error', 'Invalid customer.');
        }

        $wallet = $customer->wallet;
        if (!$wallet) {
            $wallet = $customer->wallet()->create(['balance' => 0]);
        }

        $subtotal = 0;
        $itemsData = [];
        foreach ($request->items as $item) {
            if (empty($item['product_id']) || (float) ($item['quantity'] ?? 0) <= 0) {
                continue;
            }
            $product = Product::find($item['product_id']);
            $qty = (float) $item['quantity'];
            $total = $product->price_per_unit * $qty;
            $subtotal += $total;
            $itemsData[] = [
                'product_id' => $product->id,
                'quantity' => $qty,
                'unit_price' => $product->price_per_unit,
                'total_price' => $total,
            ];
        }

        if (empty($itemsData) || $subtotal <= 0) {
            return back()->with('error', 'Add at least one item with quantity.');
        }

        if ($wallet->balance < $subtotal) {
            return back()->with('error', 'Customer wallet balance (' . $wallet->balance . ' coins) is less than order total (' . $subtotal . ' coins).');
        }

        DB::transaction(function () use ($request, $customer, $subtotal, $itemsData) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'field_member_id' => Auth::id(),
                'area_id' => Auth::user()->area_id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'total_coins' => $subtotal,
                'delivery_address' => $request->delivery_address ?? $customer->address,
                'notes' => $request->notes,
                'order_date' => today(),
            ]);
            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }
        });

        return redirect()->route('field.orders.index')->with('success', 'Order created.');
    }
}
