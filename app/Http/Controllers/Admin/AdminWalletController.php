<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminWalletController extends Controller
{
    public function index(Request $request)
    {
        $userIds = User::where('area_id', Auth::user()->area_id)->pluck('id');
        $query = \App\Models\Wallet::with('user')->whereIn('user_id', $userIds);
        if ($request->filled('search')) {
            $term = $request->search;
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
        }
        $wallets = $query->orderByDesc('balance')->paginate(20);
        return view('admin.wallets.index', compact('wallets'));
    }

    public function recharge(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);
        $user = User::findOrFail($request->user_id);
        if ($user->area_id !== Auth::user()->area_id) {
            abort(403);
        }
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);
        $wallet->add(
            (float) $request->amount,
            'deposit',
            null,
            null,
            $request->notes ?? 'Recharge by area admin',
            auth()->id()
        );
        return back()->with('success', 'Coins recharged.');
    }
}
