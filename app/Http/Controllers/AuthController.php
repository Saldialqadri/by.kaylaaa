<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Keranjang;
use App\Models\Pelanggan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.']);
        }

        $user = Auth::user()->loadMissing('role');

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda sedang nonaktif. Silakan hubungi administrator.']);
        }

        $request->session()->regenerate();

        return $this->redirectAfterLogin($user);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin(Auth::user());
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $rolePelanggan = Role::query()->firstOrCreate(
                ['slug' => Role::PELANGGAN],
                ['nama_role' => 'Pelanggan', 'deskripsi' => 'Pembeli / pelanggan toko']
            );

            $user = User::query()->create([
                'role_id' => $rolePelanggan->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'no_telepon' => $validated['no_telepon'],
                'is_active' => true,
            ]);

            $pelanggan = Pelanggan::query()->create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['name'],
                'no_telepon' => $validated['no_telepon'],
                'alamat' => $validated['alamat'] ?? null,
                'kota' => $validated['kota'] ?? 'Makassar',
            ]);

            Keranjang::query()->create([
                'pelanggan_id' => $pelanggan->id,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Selamat datang di by.kaylaaa E.Craft! Akun Anda berhasil dibuat.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }

    public function profile(): View
    {
        $user = Auth::user()->loadMissing(['role', 'pelanggan', 'penjual']);

        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user()->loadMissing(['role', 'pelanggan', 'penjual']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'no_telepon' => ['required', 'string', 'min:9', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'kota' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:15'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'no_telepon' => $validated['no_telepon'],
            ...(! empty($validated['password']) ? ['password' => Hash::make($validated['password'])] : []),
        ]);

        if ($user->pelanggan !== null) {
            $user->pelanggan->update([
                'nama_lengkap' => $validated['name'],
                'no_telepon' => $validated['no_telepon'],
                'alamat' => $validated['alamat'] ?? $user->pelanggan->alamat,
                'kota' => $validated['kota'] ?? $user->pelanggan->kota,
                'kode_pos' => $validated['kode_pos'] ?? $user->pelanggan->kode_pos,
            ]);
        }

        if ($user->penjual !== null) {
            $user->penjual->update([
                'no_whatsapp' => $validated['no_telepon'],
                'alamat_toko' => $validated['alamat'] ?? $user->penjual->alamat_toko,
                'kota' => $validated['kota'] ?? $user->penjual->kota,
            ]);
        }

        return back()->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    /**
     * Memperbarui email, nomor telepon, dan kata sandi akun.
     */
    public function updateSecurity(Request $request): RedirectResponse
    {
        $user = Auth::user()->loadMissing(['pelanggan', 'penjual']);

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($user->id)],
            'no_telepon' => ['required', 'string', 'min:9', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.min' => 'Nomor telepon minimal 9 digit.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update([
            'email' => $validated['email'],
            'no_telepon' => $validated['no_telepon'],
            ...(! empty($validated['password']) ? ['password' => Hash::make($validated['password'])] : []),
        ]);

        if ($user->pelanggan !== null) {
            $user->pelanggan->update(['no_telepon' => $validated['no_telepon']]);
        }

        if ($user->penjual !== null) {
            $user->penjual->update(['no_whatsapp' => $validated['no_telepon']]);
        }

        return back()->with('success', 'Email, nomor telepon, dan kata sandi berhasil diperbarui.');
    }

    private function redirectAfterLogin(User $user): RedirectResponse
    {
        $user->loadMissing('role');

        if ($user->hasRole(Role::ADMIN, Role::PENJUAL)) {
            return redirect()->intended(route('dashboard.index'));
        }

        return redirect()->intended(route('home'));
    }
}
