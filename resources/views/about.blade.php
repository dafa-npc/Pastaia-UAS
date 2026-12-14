@extends('layouts.public')

@section('title', 'Tentang La Pastaia')

@section('content')

    {{-- Header --}}
    <div class="rounded-4 p-4 p-md-5 mb-4 text-white shadow-sm text-center"
         style="background: linear-gradient(135deg, #7C1D1D 0%, #a63232 100%);">
        <i class="bi bi-cup-hot-fill" style="font-size: 3rem;"></i>
        <h2 class="fw-bold mt-2 mb-2">Tentang La Pastaia</h2>
        <p class="mb-0 opacity-75 mx-auto" style="max-width: 640px;">
            Aplikasi web katalog menu dan simulasi pemesanan untuk restoran pasta,
            supaya memilih menu dan menyiapkan pesanan jadi lebih cepat dan mudah.
        </p>
    </div>

    {{-- Apa itu La Pastaia --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-maroon mb-3">Apa itu La Pastaia?</h4>
            <p class="mb-2">
                <strong>La Pastaia</strong> adalah aplikasi web untuk menampilkan daftar menu restoran pasta secara
                lengkap, mulai dari foto, kategori, harga, sampai deskripsi tiap hidangan.
                Pengunjung bisa mencari menu, menyaring berdasarkan kategori, mengurutkan harga,
                lalu menyusun pesanan lewat keranjang.
            </p>
            <p class="mb-0 text-muted">
                Pemesanan di web ini bersifat <strong>simulasi</strong>: tidak ada pembayaran online dan pesanan
                tidak dikirim ke server. Hasil akhirnya berupa struk digital yang bisa ditunjukkan ke kasir.
                Pengelolaan data menu dilakukan oleh admin lewat halaman khusus yang dilindungi login.
            </p>
        </div>
    </div>

    {{-- Angka ringkas --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-center">
                <div class="card-body py-4">
                    <div class="display-5 fw-bold text-maroon">{{ $totalMenu }}</div>
                    <div class="text-muted">Menu tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-center">
                <div class="card-body py-4">
                    <div class="display-5 fw-bold text-maroon">{{ count($kategoris) }}</div>
                    <div class="text-muted">Kategori menu</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kategori --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-maroon mb-3">Kategori Menu</h4>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($kategoris as $kategori)
                    <a href="{{ route('katalog.index', ['kategori' => $kategori]) }}"
                       class="btn btn-outline-maroon rounded-pill btn-sm px-3">
                        {{ $kategori }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Fitur --}}
    <h4 class="fw-bold text-maroon mb-3">Apa yang Bisa Dilakukan?</h4>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-search fs-2 text-maroon"></i>
                    <h6 class="fw-bold mt-2">Cari &amp; Filter Menu</h6>
                    <p class="text-muted small mb-0">
                        Cari berdasarkan nama, saring per kategori, dan urutkan dari yang termurah atau termahal.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-cart3 fs-2 text-maroon"></i>
                    <h6 class="fw-bold mt-2">Simulasi Pemesanan</h6>
                    <p class="text-muted small mb-0">
                        Masukkan menu ke keranjang, atur jumlah porsi, dan lihat Subtotal, PPN 10%, serta Total Bayar otomatis.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-receipt fs-2 text-maroon"></i>
                    <h6 class="fw-bold mt-2">Struk Digital</h6>
                    <p class="text-muted small mb-0">
                        Isi nama dan nomor meja, konfirmasi pesanan, lalu tunjukkan struk digital ke kasir.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Cara memesan --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-maroon mb-3">Cara Memesan</h4>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="fw-bold fs-4 text-maroon">1</div>
                    <div class="small">Pilih menu di katalog, lihat detailnya bila perlu.</div>
                </div>
                <div class="col-md-3">
                    <div class="fw-bold fs-4 text-maroon">2</div>
                    <div class="small">Tekan <strong>+ Pesan</strong> untuk memasukkan ke keranjang.</div>
                </div>
                <div class="col-md-3">
                    <div class="fw-bold fs-4 text-maroon">3</div>
                    <div class="small">Buka <strong>Keranjang Pesanan</strong>, atur porsi, isi nama dan nomor meja.</div>
                </div>
                <div class="col-md-3">
                    <div class="fw-bold fs-4 text-maroon">4</div>
                    <div class="small">Tekan <strong>Konfirmasi Pesanan</strong> dan tunjukkan struk ke kasir.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Untuk admin --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-maroon mb-3">Untuk Pengelola (Admin)</h4>
            <p class="mb-2">
                Admin dapat masuk lewat tombol <strong>Login Admin</strong> untuk mengelola data menu:
                menambah, melihat, mengubah, dan menghapus menu (lengkap dengan upload foto),
                memantau ringkasan data, serta mengunduh laporan menu dalam bentuk PDF.
            </p>
        </div>
    </div>

    {{-- Teknologi --}}
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold text-maroon mb-3">Teknologi yang Digunakan</h4>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge text-bg-dark">Laravel 12</span>
                <span class="badge text-bg-dark">PHP 8.3</span>
                <span class="badge text-bg-dark">MySQL</span>
                <span class="badge text-bg-dark">Bootstrap 5</span>
                <span class="badge text-bg-dark">Bootstrap Icons</span>
                <span class="badge text-bg-dark">jQuery</span>
                <span class="badge text-bg-dark">DataTables</span>
                <span class="badge text-bg-dark">DomPDF</span>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('katalog.index') }}" class="btn btn-maroon btn-lg rounded-pill px-4">
            <i class="bi bi-grid me-1"></i> Lihat Katalog Menu
        </a>
    </div>
@endsection