<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Wallet;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['customer', 'approvedBy']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $loans = $query->latest()->paginate(20);
        return view('super.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['customer', 'approvedBy', 'repayments']);
        return view('super.loans.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending.');
        }
        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);
        $wallet = $loan->customer->wallet;
        if (!$wallet) {
            $wallet = $loan->customer->wallet()->create(['balance' => 0]);
        }
        $wallet->add(
            (float) $loan->amount,
            'loan_disbursement',
            'Loan',
            $loan->id,
            'Loan disbursement',
            auth()->id()
        );
        $loan->update([
            'status' => 'active',
            'approved_by' => auth()->id(),
            'disbursed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);
        return back()->with('success', 'Loan approved and disbursed.');
    }

    public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending.');
        }
        $request->validate(['admin_notes' => 'nullable|string']);
        $loan->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'admin_notes' => $request->admin_notes,
        ]);
        return back()->with('success', 'Loan rejected.');
    }
}
