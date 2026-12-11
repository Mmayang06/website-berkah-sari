<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            if (! Auth::user()->isAktif()) {
                $this->forceLogout($request);

                return redirect()->route('portal.login')
                    ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Ketua.']);
            }

            return redirect()->route($this->dashboardRoute(Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        if (! Auth::user()->isAktif()) {
            $this->forceLogout($request);

            return back()
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi Ketua.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->route($this->dashboardRoute(Auth::user()->role));
    }

    public function logout(Request $request)
    {
        $this->forceLogout($request);

        return redirect()->route('portal.login');
    }

    private function forceLogout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    private function dashboardRoute(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'admin', 'ketua' => 'ketua.dashboard',
            'pengurus' => 'pengurus.dashboard',
            default => 'petugas.pilih',
        };
    }
}
