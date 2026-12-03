<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriRequest;
use App\Models\KategoriProduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $query = KategoriProduk::query()->withCount('produk')->orderBy('urutan');

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where('nama_kategori', 'like', "%{$search}%");
        }

        $kategoriList = $query->paginate(10)->withQueryString();

        return view('dashboard.kategori.index', compact('kategoriList'));
    }

    public function create(): View
    {
        return view('dashboard.kategori.form', ['kategori' => new KategoriProduk()]);
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nama_kategori']);
        $data['is_active'] = $request->boolean('is_active', true);

        KategoriProduk::query()->create($data);

        return redirect()->route('dashboard.kategori.index')->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function edit(KategoriProduk $kategori): View
    {
        return view('dashboard.kategori.form', compact('kategori'));
    }

    public function update(KategoriRequest $request, KategoriProduk $kategori): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nama_kategori']);
        $data['is_active'] = $request->boolean('is_active');

        $kategori->update($data);

        return redirect()->route('dashboard.kategori.index')->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(KategoriProduk $kategori): RedirectResponse
    {
        if ($kategori->produk()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk terkait.');
        }

        $kategori->delete();

        return redirect()->route('dashboard.kategori.index')->with('success', 'Kategori produk berhasil dihapus.');
    }
}
