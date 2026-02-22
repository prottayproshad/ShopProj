<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CustomerWalletController extends Controller
{
    public function index()
    {
        $wallet = Auth::user()->wallet;
        if (!$wallet) {
            $wallet = Auth::user()->wallet()->create(['balance' => 0]);
        }
        $transactions = $wallet->transactions()->paginate(20);
        return view('customer.wallet.index', compact('wallet', 'transactions'));
    }
}
