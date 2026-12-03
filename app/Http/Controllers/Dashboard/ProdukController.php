<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Models\FotoProduk;
use App\Models\KategoriProduk;
use App\Models\Penjual;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        $penjualId = $user->isPenjual() ? $user->penjual?->id : null;

        $query = Produk::query()
            ->with(['kategori', 'fotoProduk', 'penjual'])
            ->when($penjualId !== null, fn ($q) => $q->where('penjual_id', $penjualId))
            ->latest();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($search): void {
                $sub->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kode_produk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', (int) $request->input('kategori_id'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'aktif');
        }

        $produkList = $query->paginate(10)->withQueryString();
        $kategoriList = KategoriProduk::query()->orderBy('urutan')->get();

        return view('dashboard.produk.index', compact('produkList', 'kategoriList'));
    }

    public function create(): View
    {
        $kategoriList = KategoriProduk::query()->where('is_active', true)->orderBy('urutan')->get();
        $produk = new Produk(['stok' => 10, 'berat_gram' => 700, 'is_active' => true]);

        return view('dashboard.produk.form', compact('produk', 'kategoriList'));
    }

    public function store(ProdukRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user()->loadMissing('penjual');
        $penjual = $user->penjual ?? Penjual::query()->firstOrFail();

        $persenDiskon = $this->hitungPersenDiskon((int) $validated['harga'], $validated['harga_diskon'] ?? null);
        $slug = $this->uniqueSlug($validated['nama_produk']);

        DB::transaction(function () use ($request, $validated, $penjual, $persenDiskon, $slug): void {
            $produk = Produk::query()->create([
                'penjual_id' => $penjual->id,
                'kategori_id' => (int) $validated['kategori_id'],
                'kode_produk' => strtoupper(trim($validated['kode_produk'])),
                'nama_produk' => $validated['nama_produk'],
                'slug' => $slug,
                'deskripsi' => $validated['deskripsi'],
                'spesifikasi' => $validated['spesifikasi'] ?? null,
                'harga' => (int) $validated['harga'],
                'harga_diskon' => ! empty($validated['harga_diskon']) ? (int) $validated['harga_diskon'] : null,
                'persen_diskon' => $persenDiskon,
                'stok' => (int) $validated['stok'],
                'berat_gram' => (int) $validated['berat_gram'],
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->hasFile('foto_utama')) {
                $path = $request->file('foto_utama')->store('products', 'uploads');
                FotoProduk::query()->create([
                    'produk_id' => $produk->id,
                    'path_foto' => 'uploads/' . $path,
                    'alt_text' => $produk->nama_produk,
                    'is_utama' => true,
                    'urutan' => 1,
                ]);
            }

            if ($request->hasFile('foto_tambahan')) {
                foreach ($request->file('foto_tambahan') as $idx => $file) {
                    $path = $file->store('products', 'uploads');
                    FotoProduk::query()->create([
                        'produk_id' => $produk->id,
                        'path_foto' => 'uploads/' . $path,
                        'alt_text' => $produk->nama_produk,
                        'is_utama' => false,
                        'urutan' => $idx + 2,
                    ]);
                }
            }
        });

        return redirect()->route('dashboard.produk.index')->with('success', 'Produk baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Produk $produk): View
    {
        $this->authorizeProdukAccess($produk);
        $produk->load('fotoProduk');
        $kategoriList = KategoriProduk::query()->where('is_active', true)->orderBy('urutan')->get();

        return view('dashboard.produk.form', compact('produk', 'kategoriList'));
    }

    public function update(ProdukRequest $request, Produk $produk): RedirectResponse
    {
        $this->authorizeProdukAccess($produk);
        $validated = $request->validated();

        $persenDiskon = $this->hitungPersenDiskon((int) $validated['harga'], $validated['harga_diskon'] ?? null);

        DB::transaction(function () use ($request, $validated, $produk, $persenDiskon): void {
            $produk->update([
                'kategori_id' => (int) $validated['kategori_id'],
                'kode_produk' => strtoupper(trim($validated['kode_produk'])),
                'nama_produk' => $validated['nama_produk'],
                'slug' => $this->uniqueSlug($validated['nama_produk'], $produk->id),
                'deskripsi' => $validated['deskripsi'],
                'spesifikasi' => $validated['spesifikasi'] ?? null,
                'harga' => (int) $validated['harga'],
                'harga_diskon' => ! empty($validated['harga_diskon']) ? (int) $validated['harga_diskon'] : null,
                'persen_diskon' => $persenDiskon,
                'stok' => (int) $validated['stok'],
                'berat_gram' => (int) $validated['berat_gram'],
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($request->hasFile('foto_utama')) {
                $produk->fotoProduk()->update(['is_utama' => false]);
                $path = $request->file('foto_utama')->store('products', 'uploads');
                FotoProduk::query()->create([
                    'produk_id' => $produk->id,
                    'path_foto' => 'uploads/' . $path,
                    'alt_text' => $produk->nama_produk,
                    'is_utama' => true,
                    'urutan' => 1,
                ]);
            }

            if ($request->hasFile('foto_tambahan')) {
                $nextOrder = ((int) $produk->fotoProduk()->max('urutan')) + 1;
                foreach ($request->file('foto_tambahan') as $idx => $file) {
                    $path = $file->store('products', 'uploads');
                    FotoProduk::query()->create([
                        'produk_id' => $produk->id,
                        'path_foto' => 'uploads/' . $path,
                        'alt_text' => $produk->nama_produk,
                        'is_utama' => false,
                        'urutan' => $nextOrder + $idx,
                    ]);
                }
            }
        });

        return redirect()->route('dashboard.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        $this->authorizeProdukAccess($produk);

        if ($produk->detailPesanan()->exists()) {
            $produk->update(['is_active' => false]);

            return redirect()->route('dashboard.produk.index')
                ->with('success', 'Produk dinonaktifkan karena sudah memiliki riwayat pesanan.');
        }

        $produk->delete();

        return redirect()->route('dashboard.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function authorizeProdukAccess(Produk $produk): void
    {
        $user = Auth::user()->loadMissing(['role', 'penjual']);
        if ($user->isPenjual() && $user->penjual?->id !== $produk->penjual_id) {
            abort(403, 'Anda hanya dapat mengelola produk milik toko Anda.');
        }
    }

    private function hitungPersenDiskon(int $harga, int|string|null $hargaDiskon): int
    {
        $diskon = (int) ($hargaDiskon ?? 0);
        if ($diskon <= 0 || $diskon >= $harga) {
            return 0;
        }

        return (int) round((($harga - $diskon) / $harga) * 100);
    }

    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama);
        $slug = $base;
        $counter = 1;

        while (
            Produk::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
