<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user',
        ])) {
            return back()->withErrors([
                'email' => 'Email atau password user salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect('/home');
    }

    public function createAdmin(): View
    {
        return view('auth.admin-login');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'admin',
        ])) {
            return back()->with('error', 'Email atau password admin salah.');
        }

        $request->session()->regenerate();

        return redirect('/admin/dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdmin) {
            return redirect('/admin/login');
        }

        return redirect('/login');
    }
}