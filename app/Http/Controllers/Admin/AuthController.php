<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use KpControl\LocalSso\OwnerSession;

class AuthController
{
    public function create(Request $request): View|RedirectResponse
    {
        if (Auth::user()?->is_admin) {
            return redirect()->route('admin.leads.index');
        }

        if (app()->isLocal() && config('kp_local_sso.directory') && ! $request->boolean('standalone')) {
            require_once dirname(base_path(), 1).'/KP Control/local-sso/OwnerSession.php';

            return OwnerSession::redirectFrom($request, 'kp-motors', '/admin');
        }

        return view('admin.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $request->session()->regenerate();
        $request->session()->put('kp_control_generation', 'standalone');

        if (! $request->user()->is_admin) {
            return redirect()->route('public.home');
        }

        return redirect()->intended(route('admin.leads.index'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.home');
    }
}
