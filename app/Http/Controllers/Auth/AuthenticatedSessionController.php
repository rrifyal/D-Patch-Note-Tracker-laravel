<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        $showDemo = (bool) config('demo.enabled')
            && trim((string) config('demo.email')) !== ''
            && (string) config('demo.password') !== '';

        return view('auth.login', [
            'showDemo' => $showDemo,
            'demoEmail' => trim((string) config('demo.email')),
            'demoPassword' => (string) config('demo.password'),
        ]);
    }

    /**
     * Proses permintaan login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('success', 'Berhasil masuk. Selamat datang kembali!');
    }

    /**
     * Logout dan hancurkan sesi.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
