<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminLoginController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAuthenticatedUser();
        }

        return view('admin.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresá tu correo.',
            'email.email' => 'Ingresá un correo válido.',
            'password.required' => 'Ingresá tu contraseña.',
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'admin',
            'is_active' => true,
        ], $request->boolean('remember'))) {
            Log::warning('Intento de acceso fallido al panel de administración', [
                'email' => $credentials['email'],
                'ip' => $request->ip(),
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Las credenciales no son correctas o la cuenta no está activa.']);
        }

        $request->session()->regenerate();

        Auth::user()?->forceFill(['last_login_at' => now()])->save();

        return $this->redirectAuthenticatedUser();
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Cerraste sesión.');
    }

    private function redirectAuthenticatedUser(): RedirectResponse
    {
        if (Auth::user()?->must_change_password) {
            return redirect()->route('admin.password.edit');
        }

        return redirect()->route('admin.dashboard');
    }
}
