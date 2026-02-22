<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoanController extends Controller
{
    public function index(Request $request)
    {
        $customerIds = \App\Models\User::where('area_id', Auth::user()->area_id)->where('role', 'customer')->pluck('id');
        $query = Loan::with('customer')->whereIn('customer_id', $customerIds);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $loans = $query->latest()->paginate(20);
        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        if ($loan->customer->area_id !== Auth::user()->area_id) {
            abort(403);
        }
        $loan->load(['customer', 'approvedBy', 'repayments']);
        return view('admin.loans.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if ($loan->customer->area_id !== Auth::user()->area_id) {
            abort(403);
        }
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending.');
        }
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
        if ($loan->customer->area_id !== Auth::user()->area_id) {
            abort(403);
        }
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending.');
        }
        $loan->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'admin_notes' => $request->admin_notes ?? null,
        ]);
        return back()->with('success', 'Loan rejected.');
    }
}
