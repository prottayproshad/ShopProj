<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerLoanController extends Controller
{
    public function index()
    {
        $loans = Loan::where('customer_id', Auth::id())->latest()->paginate(15);
        return view('customer.loans.index', compact('loans'));
    }

    public function create()
    {
        return view('customer.loans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:100',
            'repayment_frequency' => 'required|in:weekly,monthly',
            'installment_count' => 'required|integer|min:1|max:52',
        ]);
        $installmentAmount = round($data['amount'] / $data['installment_count'], 2);
        Loan::create([
            'customer_id' => Auth::id(),
            'amount' => $data['amount'],
            'amount_remaining' => $data['amount'],
            'status' => 'pending',
            'repayment_frequency' => $data['repayment_frequency'],
            'installment_count' => $data['installment_count'],
            'installment_amount' => $installmentAmount,
        ]);
        return redirect()->route('customer.loans.index')->with('success', 'Loan request submitted.');
    }

    public function show(Loan $loan)
    {
        if ($loan->customer_id !== Auth::id()) {
            abort(403);
        }
        $loan->load('repayments');
        return view('customer.loans.show', compact('loan'));
    }
}
