<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attempt = Auth::attempt([
            $loginField => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'));

        if (!$attempt) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email/Username atau kata sandi tidak sesuai.']);
        }

        $user = Auth::user();

        if ($user->status !== 'active') {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi Administrator.']);
        }

        $request->session()->regenerate();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'LOGIN',
            'description' => "Pengguna {$user->name} ({$user->role}) masuk ke sistem.",
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        return $this->redirectByRole($user->role);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'nim' => ['nullable', 'string', 'max:30', 'unique:users,nim'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nim' => $validated['nim'] ?? null,
            'faculty' => $validated['faculty'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
            'status' => 'active',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'REGISTER',
            'description' => "Akun mahasiswa baru terdaftar: {$user->name} ({$user->email}).",
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'LOGOUT',
                'description' => 'Pengguna ' . Auth::user()->name . ' keluar dari sistem.',
                'entity_type' => 'User',
                'entity_id' => Auth::id(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'panitia' => redirect()->route('organizer.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }
}