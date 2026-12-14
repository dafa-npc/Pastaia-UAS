@extends('layouts.admin')

@section('title', 'Detail Menu')
@section('page_title', 'Detail Data Menu')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-info-circle me-2 text-maroon"></i>Detail Menu #{{ $menu->id_menu }}</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="row g-4">
                <div class="col-lg-4">
                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}"
                         class="w-100 rounded-4 shadow-sm" style="height: 260px; object-fit: cover;"
                         onerror="this.onerror=null;this.src='{{ $menu->gambar_fallback }}';">
                </div>
                <div class="col-lg-8">
                    <table class="table table-borderless align-middle mb-3">
                        <tr>
                            <th style="width: 28%;" class="text-muted fw-semibold">ID Menu</th>
                            <td>{{ $menu->id_menu }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold">Nama Menu</th>
                            <td class="fw-bold">{{ $menu->nama_menu }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold">Kategori</th>
                            <td><span class="badge rounded-pill {{ $menu->kategori_badge }}">{{ $menu->kategori }}</span></td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold">Harga</th>
                            <td class="fw-bold text-maroon">{{ $menu->harga_rupiah }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted fw-semibold">Deskripsi</th>
                            <td>{{ $menu->deskripsi }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection