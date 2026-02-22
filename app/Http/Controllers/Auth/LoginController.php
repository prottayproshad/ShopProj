<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if (!$user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages(['email' => 'Your account is inactive.']);
        }

        return redirect()->intended($this->redirectTo());
    }

    protected function redirectTo(): string
    {
        $user = Auth::user();
        return match ($user->role) {
            'super_admin' => route('super.dashboard'),
            'area_admin' => route('admin.dashboard'),
            'field_member' => route('field.dashboard'),
            'customer' => route('customer.dashboard'),
            'delivery_staff' => route('delivery.dashboard'),
            default => route('customer.dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
