<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * تسجيل الدخول والخروج. الأدمن بيضيف اللاعبين وحساباتهم، فمفيش تسجيل عام.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'اكتب البريد الإلكتروني.',
            'email.email'       => 'صيغة البريد غير صحيحة.',
            'password.required' => 'اكتب كلمة السر.',
        ]);

        // الحساب لازم يكون مفعّل
        $ok = Auth::attempt(
            ['email' => $data['email'], 'password' => $data['password'], 'is_active' => true],
            $request->boolean('remember')
        );

        if (!$ok) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'بيانات الدخول غير صحيحة أو الحساب موقوف.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->isAdmin() ? route('admin.dashboard') : route('player.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
