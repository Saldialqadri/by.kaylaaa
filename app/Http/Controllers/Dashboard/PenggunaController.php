<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with(['role', 'pelanggan', 'penjual'])->latest();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $roleSlug = (string) $request->input('role');
            $query->whereHas('role', fn ($q) => $q->where('slug', $roleSlug));
        }

        $users = $query->paginate(12)->withQueryString();
        $roles = Role::query()->orderBy('id')->get();

        return view('dashboard.pengguna.index', compact('users', 'roles'));
    }

    public function updateRoleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id() && ! $request->boolean('is_active')) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role_id' => ['required', Rule::exists('roles', 'id')],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'role_id' => (int) $validated['role_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Peran dan status pengguna "' . $user->name . '" berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $user->loadMissing(['pelanggan', 'penjual']);

        if ($user->pelanggan !== null && $user->pelanggan->pesanan()->exists()) {
            return back()->with('error', 'Pengguna "' . $user->name . '" tidak dapat dihapus karena masih memiliki riwayat pesanan. Silakan nonaktifkan status Aktif saja.');
        }

        if ($user->penjual !== null && $user->penjual->produk()->exists()) {
            return back()->with('error', 'Pengguna "' . $user->name . '" tidak dapat dihapus karena masih memiliki produk terdaftar. Silakan nonaktifkan status Aktif saja.');
        }

        $produkIds = $user->pelanggan !== null
            ? $user->pelanggan->ulasan()->pluck('produk_id')->unique()->all()
            : [];

        $nama = $user->name;
        $user->delete();

        if (! empty($produkIds)) {
            \App\Models\Produk::query()->whereIn('id', $produkIds)->get()->each->recalculateRating();
        }

        return back()->with('success', 'Pengguna "' . $nama . '" berhasil dihapus.');
    }

    public function ulasanIndex(Request $request): View
    {
        $query = Ulasan::query()->with(['produk', 'pelanggan'])->latest();

        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->input('rating'));
        }

        $ulasanList = $query->paginate(12)->withQueryString();

        return view('dashboard.ulasan.index', compact('ulasanList'));
    }

    public function toggleUlasan(Ulasan $ulasan): RedirectResponse
    {
        $ulasan->update(['is_approved' => ! $ulasan->is_approved]);
        $ulasan->produk?->recalculateRating();

        return back()->with('success', 'Status moderasi ulasan berhasil diubah.');
    }

    public function destroyUlasan(Ulasan $ulasan): RedirectResponse
    {
        $produk = $ulasan->produk;
        $ulasan->delete();
        $produk?->recalculateRating();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
