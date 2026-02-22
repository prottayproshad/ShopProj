<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $query = Wallet::with('user');
        if ($request->filled('search')) {
            $term = $request->search;
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
        }
        $wallets = $query->orderByDesc('balance')->paginate(20);
        return view('super.wallets.index', compact('wallets'));
    }

    public function recharge(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);
        $user = User::findOrFail($request->user_id);
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);
        $wallet->add(
            (float) $request->amount,
            'deposit',
            null,
            null,
            $request->notes ?? 'Manual recharge by admin',
            auth()->id()
        );
        return back()->with('success', 'Coins recharged successfully.');
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'notes' => 'required|string',
        ]);
        $user = User::findOrFail($request->user_id);
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);
        $amount = (float) $request->amount;
        if ($amount > 0) {
            $wallet->add($amount, 'adjustment', null, null, $request->notes, auth()->id());
        } else {
            $wallet->deduct(abs($amount), 'adjustment', null, null, $request->notes, auth()->id());
        }
        return back()->with('success', 'Wallet adjusted.');
    }
}
