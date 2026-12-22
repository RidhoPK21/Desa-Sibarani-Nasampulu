<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('cms.auth.login');
    }

    public function login(Request $request, AuthService $auth): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        try {
            $user = $auth->attempt($data['login'], $data['password'], (string) $request->ip(), 'cms');
        } catch (HttpException $e) {
            return back()->withInput($request->only('login'))->withErrors(['login' => $e->getMessage()]);
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        // cegah session fixation
        $request->session()->regenerate();

        return redirect()->intended(route('cms.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        activity('auth')->causedBy($user)->performedOn($user)->withProperties(['channel' => 'cms'])->event('logout')->log('Logout');

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
