<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

// profil & password akun yang sedang login
class AkunController extends Controller
{
    public function edit(Request $request): View
    {
        return view('cms.akun', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validateWithBag('profil', [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
        ]);
        $user->update(['name' => cleanText($data['name']), 'email' => $data['email']]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request, AuthService $auth): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults()],
        ]);

        $user = $request->user();
        $auth->changePassword($user, $data['password']);
        // sesi di perangkat lain ikut berakhir (auth.session), sesi ini tetap login
        $request->session()->put('password_hash_web', $user->getAuthPassword());
        $request->session()->regenerate();
        Auth::guard('web')->setUser($user);

        return back()->with('success', 'Password berhasil diganti. Sesi di perangkat lain telah diakhiri.');
    }
}
