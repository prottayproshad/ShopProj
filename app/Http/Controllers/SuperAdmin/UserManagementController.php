<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('area')->where('role', '!=', 'super_admin');
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
        }
        $users = $query->latest()->paginate(20);
        $areas = Area::where('is_active', true)->get();
        return view('super.users.index', compact('users', 'areas'));
    }

    public function create()
    {
        $areas = Area::where('is_active', true)->get();
        return view('super.users.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:area_admin,field_member,customer,delivery_staff',
            'area_id' => 'nullable|exists:areas,id',
            'assigned_admin_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $user = User::create($data);
        $user->wallet()->create(['balance' => 0]);
        return redirect()->route('super.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        if ($user->role === 'super_admin') {
            abort(404);
        }
        $areas = Area::where('is_active', true)->get();
        $areaAdmins = $user->area ? $user->area->areaAdmins()->get() : collect();
        return view('super.users.edit', compact('user', 'areas', 'areaAdmins'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'super_admin') {
            abort(404);
        }
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => 'required|in:area_admin,field_member,customer,delivery_staff',
            'area_id' => 'nullable|exists:areas,id',
            'assigned_admin_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');
        $user->update($data);
        return redirect()->route('super.users.index')->with('success', 'User updated.');
    }
}
