<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to = $request->get('to', now()->toDateString());

        $dailySales = Order::whereBetween('order_date', [$from, $to])
            ->where('status', 'delivered')
            ->select(DB::raw('order_date as date'), DB::raw('count(*) as orders'), DB::raw('sum(total_coins) as coins'))
            ->groupBy('order_date')
            ->orderBy('order_date')
            ->get();

        $byArea = Order::whereBetween('order_date', [$from, $to])
            ->where('status', 'delivered')
            ->select('area_id', DB::raw('count(*) as orders'), DB::raw('sum(total_coins) as coins'))
            ->groupBy('area_id')
            ->with('area')
            ->get();

        $totals = [
            'orders' => $dailySales->sum('orders'),
            'coins' => $dailySales->sum('coins'),
        ];

        return view('super.reports.index', compact('dailySales', 'byArea', 'totals', 'from', 'to'));
    }
}
