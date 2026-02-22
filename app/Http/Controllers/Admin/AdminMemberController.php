<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminMemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('area_id', Auth::user()->area_id)
            ->whereIn('role', ['field_member', 'customer', 'delivery_staff']);
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        $members = $query->latest()->paginate(20);
        return view('admin.members.index', compact('members'));
    }

    public function customers()
    {
        $customers = User::where('area_id', Auth::user()->area_id)
            ->where('role', 'customer')
            ->with('wallet')
            ->latest()
            ->paginate(20);
        return view('admin.members.customers', compact('customers'));
    }
}
