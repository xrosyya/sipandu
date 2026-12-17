<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        $firstNumber = random_int(1, 9);
        $secondNumber = random_int(1, 9);

        session(['login_captcha_answer' => $firstNumber + $secondNumber]);

        return view('auth.login', [
            'captchaQuestion' => $firstNumber.' + '.$secondNumber,
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'integer'],
        ]);

        $captchaAnswer = $request->session()->pull('login_captcha_answer');
        if ($captchaAnswer === null || (int) $credentials['captcha'] !== (int) $captchaAnswer) {
            return back()
                ->withErrors(['captcha' => 'Jawaban CAPTCHA tidak sesuai.'])
                ->onlyInput('email');
        }
        unset($credentials['captcha']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        if (Auth::user()->role !== 'admin' || Auth::user()->status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Hanya akun Admin Kominfo yang dapat masuk.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
