@extends('layouts.public')

@section('title', $menu->nama_menu . ' - La Pastaia')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="w-100 h-100"
                     style="min-height: 280px; max-height: 450px; object-fit: cover;"
                     onerror="this.onerror=null;this.src='{{ $menu->gambar_fallback }}';">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <span class="badge rounded-pill {{ $menu->kategori_badge }} mb-2">{{ $menu->kategori }}</span>
                    <h3 class="fw-bold">{{ $menu->nama_menu }}</h3>
                    <div class="fs-4 fw-bold text-maroon mb-3">{{ $menu->harga_rupiah }}</div>
                    <h6 class="fw-semibold">Deskripsi</h6>
                    <p class="text-muted">{{ $menu->deskripsi }}</p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-maroon">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection