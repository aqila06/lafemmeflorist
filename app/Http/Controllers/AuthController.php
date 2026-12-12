<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\RegisterResetLinkNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'Admin'
                ? redirect()->route('dashboard')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            session(['last_login' => now()]);

            if (Auth::user()->role === 'Admin') {
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Login berhasil sebagai Admin!');
            }

            return redirect()->route('home')
                ->with('success', 'Login berhasil! Selamat datang, ' . Auth::user()->name);
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('guest.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Pelanggan',
        ]);
        
        $user->notify(new RegisterResetLinkNotification());

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil sebagai Pelanggan! Silakan login.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
                ->stateless()
                ->user();

            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'password' => Hash::make(Str::random(16)),
                    'role' => 'Pelanggan',
                ]
            );

            Auth::login($user);
            request()->session()->regenerate();
            session(['last_login' => now()]);

            if ($user->role === 'Admin') {
                return redirect()->route('dashboard')
                    ->with('success', 'Login berhasil sebagai Admin!');
            }

            return redirect()->route('home')
                ->with('success', 'Login Google berhasil! Selamat datang, ' . $user->name);
        } 
        catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Gagal login menggunakan Google. Silakan coba lagi.']);
        }
    }
}