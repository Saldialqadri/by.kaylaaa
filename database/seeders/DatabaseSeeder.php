<?php

namespace Database\Seeders;

use App\Models\DetailKeranjang;
use App\Models\DetailPesanan;
use App\Models\FotoProduk;
use App\Models\KategoriProduk;
use App\Models\Keranjang;
use App\Models\NewsletterSubscriber;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Penjual;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Role;
use App\Models\Ulasan;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roleAdmin = Role::query()->updateOrCreate(
            ['slug' => Role::ADMIN],
            ['nama_role' => 'Admin', 'deskripsi' => 'Administrator sistem dengan akses penuh']
        );
        $rolePenjual = Role::query()->updateOrCreate(
            ['slug' => Role::PENJUAL],
            ['nama_role' => 'Penjual', 'deskripsi' => 'Pemilik toko pengelola produk, pesanan, dan laporan']
        );
        $rolePelanggan = Role::query()->updateOrCreate(
            ['slug' => Role::PELANGGAN],
            ['nama_role' => 'Pelanggan', 'deskripsi' => 'Pembeli yang dapat memesan buket dan memberi ulasan']
        );

        $adminUser = User::query()->updateOrCreate(
            ['email' => 'admin@kaylaacraft.id'],
            [
                'role_id' => $roleAdmin->id,
                'name' => 'Administrator Kaylaaa',
                'password' => Hash::make('password'),
                'no_telepon' => '081144001001',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $penjualUser = User::query()->updateOrCreate(
            ['email' => 'penjual@kaylaacraft.id'],
            [
                'role_id' => $rolePenjual->id,
                'name' => 'Kayla Azzahra',
                'password' => Hash::make('password'),
                'no_telepon' => '085299887766',
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $penjual = Penjual::query()->updateOrCreate(
            ['user_id' => $penjualUser->id],
            [
                'nama_toko' => 'by.kaylaaa E.Craft',
                'slug' => 'by-kaylaaa-ecraft',
                'deskripsi' => 'Spesialis buket uang, buket wisuda, buket cokelat, dan hampers hadiah custom handmade berkualitas premium di Makassar.',
                'alamat_toko' => 'Jl. Nipa-Nipa, Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan 90234',
                'kota' => 'Makassar',
                'no_whatsapp' => '085299887766',
                'logo_toko' => 'images/brand/logo-kaylaaa.png',
                'qris_image' => 'images/qris/qris-kaylaaa.jpeg',
                'nama_merchant_qris' => 'SALDI ALQADRI SYAM, HIBUR',
                'nmid_qris' => 'ID1026496253760',
                'status_verifikasi' => 'terverifikasi',
            ]
        );

        $pelangganData = [
            [
                'email' => 'pelanggan@kaylaacraft.id',
                'name' => 'Siti Rahma',
                'no_telepon' => '081241002001',
                'alamat' => 'Jl. Perintis Kemerdekaan KM 10, Tamalanrea',
                'kota' => 'Makassar',
                'kode_pos' => '90245',
            ],
            [
                'email' => 'andi.pratama@example.com',
                'name' => 'Andi Pratama',
                'no_telepon' => '081355112233',
                'alamat' => 'Jl. Pengayoman No. 42, Panakkukang',
                'kota' => 'Makassar',
                'kode_pos' => '90231',
            ],
            [
                'email' => 'nadia.putri@example.com',
                'name' => 'Nadia Putri',
                'no_telepon' => '085344778899',
                'alamat' => 'Jl. Hertasning Baru No. 18, Rappocini',
                'kota' => 'Makassar',
                'kode_pos' => '90222',
            ],
            [
                'email' => 'rizky.maulana@example.com',
                'name' => 'Rizky Maulana',
                'no_telepon' => '082199001122',
                'alamat' => 'Jl. Pettarani Blok E No. 9',
                'kota' => 'Makassar',
                'kode_pos' => '90221',
            ],
        ];

        $pelangganModels = [];
        foreach ($pelangganData as $row) {
            $u = User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'role_id' => $rolePelanggan->id,
                    'name' => $row['name'],
                    'password' => Hash::make('password'),
                    'no_telepon' => $row['no_telepon'],
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
            $pelangganModels[] = Pelanggan::query()->updateOrCreate(
                ['user_id' => $u->id],
                [
                    'nama_lengkap' => $row['name'],
                    'no_telepon' => $row['no_telepon'],
                    'alamat' => $row['alamat'],
                    'kota' => $row['kota'],
                    'kode_pos' => $row['kode_pos'],
                ]
            );
        }

        $kategoriList = [
            ['nama_kategori' => 'Buket Uang', 'slug' => 'buket-uang', 'deskripsi' => 'Rangkaian buket uang asli dengan wrapping premium dan bunga pemanis.', 'ikon' => 'banknote', 'warna_badge' => '#E8EFEA', 'urutan' => 1],
            ['nama_kategori' => 'Buket Cokelat', 'slug' => 'buket-cokelat', 'deskripsi' => 'Buket cokelat SilverQueen, Beng-Beng, dan aneka cokelat favorit.', 'ikon' => 'candy', 'warna_badge' => '#FCECE8', 'urutan' => 2],
            ['nama_kategori' => 'Buket Wisuda', 'slug' => 'buket-wisuda', 'deskripsi' => 'Buket spesial perayaan wisuda lengkap dengan topper karakter wisuda.', 'ikon' => 'graduation', 'warna_badge' => '#F5EEDC', 'urutan' => 3],
            ['nama_kategori' => 'Buket Pernikahan', 'slug' => 'buket-pernikahan', 'deskripsi' => 'Buket elegan untuk hadiah pernikahan dan momen lamaran.', 'ikon' => 'heart', 'warna_badge' => '#FCEAF0', 'urutan' => 4],
            ['nama_kategori' => 'Buket Ulang Tahun', 'slug' => 'buket-ulang-tahun', 'deskripsi' => 'Hadiah ulang tahun penuh warna lengkap dengan kartu ucapan.', 'ikon' => 'cake', 'warna_badge' => '#E8F1F8', 'urutan' => 5],
            ['nama_kategori' => 'Buket Bunga', 'slug' => 'buket-bunga', 'deskripsi' => 'Buket bunga satin, artificial premium, dan pipe cleaner handmade.', 'ikon' => 'flower', 'warna_badge' => '#F0EBF8', 'urutan' => 6],
            ['nama_kategori' => 'Buket Snack', 'slug' => 'buket-snack', 'deskripsi' => 'Buket jajanan & snack kekinian cocok untuk teman dan sahabat.', 'ikon' => 'gift', 'warna_badge' => '#FAF1E6', 'urutan' => 7],
            ['nama_kategori' => 'Hampers & Keranjang', 'slug' => 'hampers-keranjang', 'deskripsi' => 'Rangkaian keranjang bunga dan kado eksklusif untuk keluarga.', 'ikon' => 'basket', 'warna_badge' => '#E9F4EF', 'urutan' => 8],
        ];

        $kategoriMap = [];
        foreach ($kategoriList as $kat) {
            $model = KategoriProduk::query()->updateOrCreate(
                ['slug' => $kat['slug']],
                $kat + ['is_active' => true]
            );
            $kategoriMap[$kat['slug']] = $model;
        }

        $produkList = [
            [
                'kode_produk' => 'BK-001',
                'kategori' => 'buket-uang',
                'nama_produk' => 'Buket Uang 50 Ribuan & Mawar Dusty Pink',
                'slug' => 'buket-uang-50-ribuan-mawar-dusty-pink',
                'deskripsi' => 'Buket uang nominal Rp 50.000 sebanyak 10 lembar yang dirangkai rapi dengan kertas wrapping premium warna dusty pink, kain tile putih, dan dua tangkai mawar artifisial elegan.',
                'spesifikasi' => "Isi: 10 lembar pecahan Rp 50.000 (jasa rangkai + uang)\nBonus: Kartu ucapan custom & pita satin\nUkuran: Tinggi ±52 cm, Lebar ±40 cm",
                'harga' => 650000,
                'harga_diskon' => 585000,
                'persen_diskon' => 10,
                'stok' => 15,
                'berat_gram' => 850,
                'is_featured' => true,
                'jumlah_terjual' => 64,
                'fotos' => [
                    'images/products/buket-uang-50k-mawar-dustypink.png',
                    'images/gallery/koleksi-buket-uang.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-002',
                'kategori' => 'buket-cokelat',
                'nama_produk' => 'Buket Cokelat SilverQueen & Beng-Beng Hitam Merah',
                'slug' => 'buket-cokelat-silverqueen-beng-beng-hitam-merah',
                'deskripsi' => 'Perpaduan cokelat SilverQueen almond/cashew ukuran besar dan wafer Beng-Beng dibalut wrapping hitam elegan dengan bunga gerbera merah menyala.',
                'spesifikasi' => "Isi: 2 SilverQueen besar + 5 Beng-Beng + Bunga artifisial\nWarna Wrap: Hitam List Silver & Pita Merah\nUkuran: Tinggi ±48 cm",
                'harga' => 165000,
                'harga_diskon' => 132000,
                'persen_diskon' => 20,
                'stok' => 24,
                'berat_gram' => 700,
                'is_featured' => true,
                'jumlah_terjual' => 128,
                'fotos' => [
                    'images/products/buket-cokelat-silverqueen-hitam.png',
                    'images/gallery/koleksi-buket-snack.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-003',
                'kategori' => 'buket-wisuda',
                'nama_produk' => 'Buket Wisuda Hijab Snack & Uang Pink Gold',
                'slug' => 'buket-wisuda-hijab-snack-uang-pink-gold',
                'deskripsi' => 'Hadiah wisuda paling favorit! Dilengkapi topper karakter wisudawati berhijab, kombinasi snack favorit (Arden, SilverQueen, Beng-Beng), serta kipas uang pecahan 50k & 20k.',
                'spesifikasi' => "Isi: Topper Hijab Wisuda + Snack Cokelat + Uang Dekoratif\nBonus: 2 Kartu Ucapan Hati\nUkuran: Tinggi ±55 cm",
                'harga' => 350000,
                'harga_diskon' => 295000,
                'persen_diskon' => 16,
                'stok' => 12,
                'berat_gram' => 900,
                'is_featured' => true,
                'jumlah_terjual' => 95,
                'fotos' => [
                    'images/products/buket-wisuda-hijab-snack-uang.png',
                    'images/gallery/koleksi-buket-snack.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-004',
                'kategori' => 'buket-ulang-tahun',
                'nama_produk' => 'Buket Ulang Tahun Arden & SilverQueen Abu Silver',
                'slug' => 'buket-ulang-tahun-arden-silverqueen-abu-silver',
                'deskripsi' => 'Buket ulang tahun bertema elegan abu-abu dan cokelat keemasan berisi cookies Roma Arden, SilverQueen, Beng-Beng, dan bunga lily merah di bagian tengah.',
                'spesifikasi' => "Isi: 2 Roma Arden + 2 SilverQueen + 3 Beng-Beng\nBonus: Kartu ucapan Happy Birthday cetak rapi\nUkuran: Tinggi ±50 cm",
                'harga' => 185000,
                'harga_diskon' => 148000,
                'persen_diskon' => 20,
                'stok' => 18,
                'berat_gram' => 750,
                'is_featured' => true,
                'jumlah_terjual' => 82,
                'fotos' => [
                    'images/products/buket-ulang-tahun-arden-silver.png',
                    'images/gallery/koleksi-buket-snack.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-005',
                'kategori' => 'buket-uang',
                'nama_produk' => 'Buket Uang 50 Ribuan & Mawar Peach Hitam Merah',
                'slug' => 'buket-uang-50-ribuan-mawar-peach-hitam-merah',
                'deskripsi' => 'Rangkaian buket uang 15 lembar pecahan Rp 50.000 yang ditata model kipas bertingkat, berpadu wrapping hitam-merah tegas dengan mawar peach manis.',
                'spesifikasi' => "Isi: 15 lembar pecahan Rp 50.000 (Total uang Rp 750.000) + Jasa & Wrap\nWarna: Hitam, Merah Maroon, Pita Abu Satin\nUkuran: Tinggi ±55 cm",
                'harga' => 920000,
                'harga_diskon' => 845000,
                'persen_diskon' => 8,
                'stok' => 10,
                'berat_gram' => 950,
                'is_featured' => true,
                'jumlah_terjual' => 54,
                'fotos' => [
                    'images/products/buket-uang-50k-mawar-peach.png',
                    'images/gallery/koleksi-merah-maroon.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-006',
                'kategori' => 'hampers-keranjang',
                'nama_produk' => 'Keranjang Bunga Pipe Cleaner & Uang 50 Ribuan',
                'slug' => 'keranjang-bunga-pipe-cleaner-uang-50-ribuan',
                'deskripsi' => 'Hampers keranjang bunga tulip & gerbera buatan tangan dari kawat bulu (pipe cleaner) lembut dikombinasikan dengan gulungan uang 50 ribuan.',
                'spesifikasi' => "Isi: Keranjang hias pipe cleaner + 8 lembar uang 50 ribuan\nTahan selamanya (handmade kawat bulu)\nUkuran: Tinggi ±42 cm",
                'harga' => 560000,
                'harga_diskon' => 495000,
                'persen_diskon' => 12,
                'stok' => 8,
                'berat_gram' => 1100,
                'is_featured' => false,
                'jumlah_terjual' => 39,
                'fotos' => [
                    'images/products/keranjang-bunga-uang-50k.png',
                    'images/gallery/koleksi-buket-uang.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-007',
                'kategori' => 'buket-bunga',
                'nama_produk' => 'Buket Mawar Satin Merah & Uang 20 Ribuan Gliter',
                'slug' => 'buket-mawar-satin-merah-uang-20-ribuan-gliter',
                'deskripsi' => 'Buket romantis memadukan 7 kuntum mawar satin merah menyala yang dikelilingi lipatan uang 20 ribuan dan renda gliter berkilau.',
                'spesifikasi' => "Isi: 7 Mawar Satin Merah + 10 lembar Rp 20.000 + Baby Breath\nWrapping: Pink Pastel List Rose Gold\nUkuran: Diameter ±45 cm",
                'harga' => 380000,
                'harga_diskon' => 323000,
                'persen_diskon' => 15,
                'stok' => 14,
                'berat_gram' => 800,
                'is_featured' => false,
                'jumlah_terjual' => 47,
                'fotos' => [
                    'images/products/buket-bunga-merah-uang-20k.png',
                    'images/gallery/koleksi-buket-uang.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-008',
                'kategori' => 'buket-wisuda',
                'nama_produk' => 'Buket Wisuda Toga Pria Snack & Uang Abu Gold',
                'slug' => 'buket-wisuda-toga-pria-snack-uang-abu-gold',
                'deskripsi' => 'Dirancang khusus untuk wisudawan pria dengan warna abu-abu gold yang maskulin, berisi aneka cokelat, topper wisuda pria, dan kipas uang Rp 50.000.',
                'spesifikasi' => "Isi: Topper Wisudawan + SilverQueen + Arden + Beng-Beng + 12 lembar Rp 50.000\nBonus: 2 Kartu Ucapan Doa Wisuda\nUkuran: Tinggi ±58 cm",
                'harga' => 780000,
                'harga_diskon' => 699000,
                'persen_diskon' => 10,
                'stok' => 9,
                'berat_gram' => 980,
                'is_featured' => false,
                'jumlah_terjual' => 41,
                'fotos' => [
                    'images/products/buket-wisuda-toga-pria-abu.png',
                    'images/gallery/koleksi-wisuda-pernikahan.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-009',
                'kategori' => 'buket-snack',
                'nama_produk' => 'Buket Wisuda Mini Hijab Snack Cream Ungu',
                'slug' => 'buket-wisuda-mini-hijab-snack-cream-ungu',
                'deskripsi' => 'Pilihan buket wisuda ekonomis namun tetap manis dan berkesan. Berisi snack pilihan, bunga mini, dan aksen uang lipat bentuk gaun wisuda.',
                'spesifikasi' => "Isi: Topper Hijab + Astor + Choki-Choki + Beng-Beng + 4 lembar Rp 5.000\nWarna: Cream Gold & Tulle Ungu Lavender\nUkuran: Tinggi ±40 cm",
                'harga' => 125000,
                'harga_diskon' => 99000,
                'persen_diskon' => 21,
                'stok' => 30,
                'berat_gram' => 500,
                'is_featured' => false,
                'jumlah_terjual' => 112,
                'fotos' => [
                    'images/products/buket-wisuda-mini-hijab-cream.png',
                    'images/gallery/koleksi-makassar-antang.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-010',
                'kategori' => 'buket-wisuda',
                'nama_produk' => 'Buket Wisuda Lengkung Ungu Uang 50 Ribuan',
                'slug' => 'buket-wisuda-lengkung-ungu-uang-50-ribuan',
                'deskripsi' => 'Model buket asimetris melengkung (crescent style) kekinian dengan nuansa ungu mauve dan topper wisuda hijab yang sangat fotogenik.',
                'spesifikasi' => "Isi: 10 lembar Rp 50.000 model lengkung + Mawar Merah + Topper\nWrapping: Mauve & Tulle Ungu Muda\nUkuran: Tinggi ±56 cm",
                'harga' => 640000,
                'harga_diskon' => null,
                'persen_diskon' => 0,
                'stok' => 11,
                'berat_gram' => 820,
                'is_featured' => false,
                'jumlah_terjual' => 33,
                'fotos' => [
                    'images/products/buket-wisuda-lengkung-ungu-50k.png',
                    'images/gallery/koleksi-buket-uang.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-011',
                'kategori' => 'buket-pernikahan',
                'nama_produk' => 'Buket Pernikahan Uang 100 Ribuan Biru Pastel',
                'slug' => 'buket-pernikahan-uang-100-ribuan-biru-pastel',
                'deskripsi' => 'Buket pernikahan mewah warna biru pastel dan marmer emas berisi pecahan Rp 100.000 yang tersusun rapi, ideal untuk kado sahabat atau keluarga.',
                'spesifikasi' => "Isi: 10 lembar Rp 100.000 + Bunga Mawar + Kartu Happy Wedding\nWrapping: Biru Pastel Daisy & Dark Teal\nUkuran: Tinggi ±58 cm",
                'harga' => 1180000,
                'harga_diskon' => 1120000,
                'persen_diskon' => 5,
                'stok' => 7,
                'berat_gram' => 950,
                'is_featured' => false,
                'jumlah_terjual' => 27,
                'fotos' => [
                    'images/products/buket-pernikahan-uang-100k-biru.png',
                    'images/gallery/koleksi-wisuda-pernikahan.jpeg',
                ],
            ],
            [
                'kode_produk' => 'BK-012',
                'kategori' => 'buket-snack',
                'nama_produk' => 'Buket Snack & Cokelat Premium Mix Custom',
                'slug' => 'buket-snack-cokelat-premium-mix-custom',
                'deskripsi' => 'Paket buket snack ukuran jumbo dengan kombinasi wafer, biskuit, dan cokelat pilihan. Bisa request warna kertas dan kartu ucapan gratis.',
                'spesifikasi' => "Isi: 8-10 item snack & cokelat pilihan\nGratis kartu ucapan custom\nUkuran: Tinggi ±48 cm",
                'harga' => 145000,
                'harga_diskon' => 115000,
                'persen_diskon' => 21,
                'stok' => 22,
                'berat_gram' => 650,
                'is_featured' => false,
                'jumlah_terjual' => 76,
                'fotos' => [
                    'images/gallery/koleksi-buket-snack.jpeg',
                    'images/products/buket-cokelat-silverqueen-hitam.png',
                ],
            ],
        ];

        $produkModels = [];
        foreach ($produkList as $item) {
            $kategori = $kategoriMap[$item['kategori']];
            $produk = Produk::query()->updateOrCreate(
                ['kode_produk' => $item['kode_produk']],
                [
                    'penjual_id' => $penjual->id,
                    'kategori_id' => $kategori->id,
                    'nama_produk' => $item['nama_produk'],
                    'slug' => $item['slug'],
                    'deskripsi' => $item['deskripsi'],
                    'spesifikasi' => $item['spesifikasi'],
                    'harga' => $item['harga'],
                    'harga_diskon' => $item['harga_diskon'],
                    'persen_diskon' => $item['persen_diskon'],
                    'stok' => $item['stok'],
                    'berat_gram' => $item['berat_gram'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                    'jumlah_terjual' => $item['jumlah_terjual'],
                ]
            );

            $produk->fotoProduk()->delete();
            foreach ($item['fotos'] as $idx => $fotoPath) {
                FotoProduk::query()->create([
                    'produk_id' => $produk->id,
                    'path_foto' => $fotoPath,
                    'alt_text' => $produk->nama_produk,
                    'is_utama' => $idx === 0,
                    'urutan' => $idx + 1,
                ]);
            }

            $produkModels[$item['kode_produk']] = $produk;
        }

        // Seed realistic orders & payments if none exist yet
        if (Pesanan::query()->count() === 0) {
            $sampleOrders = [
                [
                    'kode_pesanan' => 'ORD-20261201-001',
                    'pelanggan' => $pelangganModels[0],
                    'status_pesanan' => Pesanan::STATUS_SELESAI,
                    'metode' => Pembayaran::METODE_QRIS,
                    'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                    'tanggal' => now()->subDays(5),
                    'items' => [
                        ['produk' => $produkModels['BK-002'], 'jumlah' => 2],
                        ['produk' => $produkModels['BK-009'], 'jumlah' => 1],
                    ],
                    'ongkir' => 0,
                    'catatan' => 'Tolong tuliskan di kartu: Selamat Wisuda ya!',
                ],
                [
                    'kode_pesanan' => 'ORD-20261202-002',
                    'pelanggan' => $pelangganModels[1],
                    'status_pesanan' => Pesanan::STATUS_SELESAI,
                    'metode' => Pembayaran::METODE_QRIS,
                    'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                    'tanggal' => now()->subDays(3),
                    'items' => [
                        ['produk' => $produkModels['BK-001'], 'jumlah' => 1],
                    ],
                    'ongkir' => 0,
                    'catatan' => 'Wrapping rapi, dikirim sore.',
                ],
                [
                    'kode_pesanan' => 'ORD-20261202-003',
                    'pelanggan' => $pelangganModels[2],
                    'status_pesanan' => Pesanan::STATUS_DIPROSES,
                    'metode' => Pembayaran::METODE_TRANSFER,
                    'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                    'tanggal' => now()->subDays(2),
                    'items' => [
                        ['produk' => $produkModels['BK-003'], 'jumlah' => 1],
                        ['produk' => $produkModels['BK-004'], 'jumlah' => 1],
                    ],
                    'ongkir' => 0,
                    'catatan' => 'Untuk acara wisuda Unhas besok pagi.',
                ],
                [
                    'kode_pesanan' => 'ORD-20261203-004',
                    'pelanggan' => $pelangganModels[3],
                    'status_pesanan' => Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
                    'metode' => Pembayaran::METODE_QRIS,
                    'status_pembayaran' => Pembayaran::STATUS_MENUNGGU_VERIFIKASI,
                    'tanggal' => now()->subHours(4),
                    'items' => [
                        ['produk' => $produkModels['BK-011'], 'jumlah' => 1],
                    ],
                    'ongkir' => 0,
                    'catatan' => 'Kartu ucapan: Happy Wedding Hasrul & Ayu.',
                ],
            ];

            foreach ($sampleOrders as $ord) {
                $subtotal = 0;
                foreach ($ord['items'] as $line) {
                    $subtotal += $line['produk']->hargaEfektif() * $line['jumlah'];
                }
                $total = $subtotal + $ord['ongkir'];

                $pesanan = Pesanan::query()->create([
                    'kode_pesanan' => $ord['kode_pesanan'],
                    'pelanggan_id' => $ord['pelanggan']->id,
                    'penjual_id' => $penjual->id,
                    'nama_penerima' => $ord['pelanggan']->nama_lengkap,
                    'telepon_penerima' => $ord['pelanggan']->no_telepon,
                    'alamat_pengiriman' => $ord['pelanggan']->alamat,
                    'kota_pengiriman' => $ord['pelanggan']->kota,
                    'catatan_pembeli' => $ord['catatan'],
                    'subtotal' => $subtotal,
                    'ongkir' => $ord['ongkir'],
                    'diskon' => 0,
                    'total_harga' => $total,
                    'status_pesanan' => $ord['status_pesanan'],
                    'tanggal_pesanan' => $ord['tanggal'],
                ]);

                foreach ($ord['items'] as $line) {
                    $hargaSatuan = $line['produk']->hargaEfektif();
                    DetailPesanan::query()->create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $line['produk']->id,
                        'nama_produk_snapshot' => $line['produk']->nama_produk,
                        'jumlah' => $line['jumlah'],
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $hargaSatuan * $line['jumlah'],
                        'catatan_item' => $ord['catatan'],
                    ]);
                }

                Pembayaran::query()->create([
                    'pesanan_id' => $pesanan->id,
                    'kode_pembayaran' => 'PAY-' . substr($ord['kode_pesanan'], 4),
                    'metode_pembayaran' => $ord['metode'],
                    'jumlah_bayar' => $total,
                    'status_pembayaran' => $ord['status_pembayaran'],
                    'bukti_bayar' => $ord['status_pembayaran'] !== Pembayaran::STATUS_MENUNGGU ? 'images/qris/qris-kaylaaa.jpeg' : null,
                    'referensi_pembayaran' => 'QRIS-' . strtoupper(substr(md5($ord['kode_pesanan']), 0, 8)),
                    'tanggal_bayar' => $ord['tanggal'],
                    'verified_by' => $ord['status_pembayaran'] === Pembayaran::STATUS_LUNAS ? $penjualUser->id : null,
                    'verified_at' => $ord['status_pembayaran'] === Pembayaran::STATUS_LUNAS ? $ord['tanggal']->copy()->addMinutes(20) : null,
                    'catatan_verifikasi' => $ord['status_pembayaran'] === Pembayaran::STATUS_LUNAS ? 'Pembayaran terverifikasi otomatis oleh merchant.' : null,
                ]);
            }
        }

        // Seed verified reviews for "Disukai Ribuan Pelanggan" & product detail pages
        if (Ulasan::query()->count() === 0) {
            $reviews = [
                [
                    'produk' => $produkModels['BK-002'],
                    'pelanggan' => $pelangganModels[0],
                    'rating' => 5,
                    'komentar' => 'Kualitas buket luar biasa rapi dan pengirimannya super cepat! by.kaylaaa E.Craft selalu jadi toko andalan saya setiap ada wisuda dan ulang tahun.',
                ],
                [
                    'produk' => $produkModels['BK-001'],
                    'pelanggan' => $pelangganModels[1],
                    'rating' => 5,
                    'komentar' => 'Harga sangat bersahabat, pelayanan admin ramah, dan hasil rangkai uangnya super mewah. Sangat direkomendasikan!',
                ],
                [
                    'produk' => $produkModels['BK-003'],
                    'pelanggan' => $pelangganModels[2],
                    'rating' => 5,
                    'komentar' => 'Suka banget sama variasi buket wisudanya, bisa custom kartu ucapan dan pembayaran QRIS langsung beres dalam satu tempat!',
                ],
                [
                    'produk' => $produkModels['BK-004'],
                    'pelanggan' => $pelangganModels[3],
                    'rating' => 5,
                    'komentar' => 'Packing sangat aman sampai lokasi di Panakkukang, warna kertas wrapping-nya persis seperti foto di katalog.',
                ],
                [
                    'produk' => $produkModels['BK-005'],
                    'pelanggan' => $pelangganModels[0],
                    'rating' => 5,
                    'komentar' => 'Lipatan uang 50 ribuannya rapi tanpa bekas lipatan tajam, mawar peach-nya juga cantik banget!',
                ],
                [
                    'produk' => $produkModels['BK-009'],
                    'pelanggan' => $pelangganModels[2],
                    'rating' => 4,
                    'komentar' => 'Cocok banget buat kado wisuda teman sekampus, harga terjangkau tapi tampilannya tetap estetik.',
                ],
            ];

            foreach ($reviews as $rev) {
                Ulasan::query()->create([
                    'produk_id' => $rev['produk']->id,
                    'pelanggan_id' => $rev['pelanggan']->id,
                    'rating' => $rev['rating'],
                    'komentar' => $rev['komentar'],
                    'is_verified_purchase' => true,
                    'is_approved' => true,
                ]);
            }
        }

        // Recalculate rating across all products (also seed baseline ratings for remaining products)
        foreach ($produkModels as $kode => $produk) {
            if ($produk->ulasan()->count() === 0) {
                Ulasan::query()->create([
                    'produk_id' => $produk->id,
                    'pelanggan_id' => $pelangganModels[1]->id,
                    'rating' => 5,
                    'komentar' => 'Buket diterima dalam kondisi sangat baik, rapi, dan sesuai pesanan.',
                    'is_verified_purchase' => true,
                    'is_approved' => true,
                ]);
            }
            $produk->recalculateRating();
        }

        // Seed demo customer wishlist & cart so badges appear nicely on login
        $demoPelanggan = $pelangganModels[0];
        Wishlist::query()->firstOrCreate([
            'pelanggan_id' => $demoPelanggan->id,
            'produk_id' => $produkModels['BK-001']->id,
        ]);
        Wishlist::query()->firstOrCreate([
            'pelanggan_id' => $demoPelanggan->id,
            'produk_id' => $produkModels['BK-003']->id,
        ]);

        $keranjang = Keranjang::query()->firstOrCreate(['pelanggan_id' => $demoPelanggan->id]);
        if ($keranjang->detailKeranjang()->count() === 0) {
            DetailKeranjang::query()->create([
                'keranjang_id' => $keranjang->id,
                'produk_id' => $produkModels['BK-002']->id,
                'jumlah' => 1,
                'harga_satuan' => $produkModels['BK-002']->hargaEfektif(),
                'catatan_item' => 'Tambahkan kartu ucapan warna emas',
            ]);
        }

        NewsletterSubscriber::query()->firstOrCreate(
            ['email' => 'sahabat@kaylaacraft.id'],
            ['subscribed_at' => now()]
        );
    }
}
