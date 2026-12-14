@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page_title', 'Tambah Data Menu')

@section('content')
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="mb-0 fw-semibold"><i class="bi bi-plus-circle me-2 text-maroon"></i>Form Tambah Menu</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Kolom kiri: data teks --}}
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label for="nama_menu" class="form-label fw-semibold">Nama Menu</label>
                            <input type="text" name="nama_menu" id="nama_menu"
                                   class="form-control @error('nama_menu') is-invalid @enderror"
                                   value="{{ old('nama_menu') }}" placeholder="Contoh: Spaghetti Carbonara">
                            @error('nama_menu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label fw-semibold">Kategori</label>
                                <select name="kategori" id="kategori"
                                        class="form-select @error('kategori') is-invalid @enderror">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                            {{ $kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label fw-semibold">Harga</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" id="harga" min="0"
                                           class="form-control @error('harga') is-invalid @enderror"
                                           value="{{ old('harga') }}" placeholder="45000">
                                    @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="5"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Tuliskan deskripsi menu...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Kolom kanan: upload gambar + preview --}}
                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">Foto Menu</label>
                        <div class="border rounded-4 p-2 bg-light mb-2">
                            <img id="previewGambar"
                                 src="https://placehold.co/600x400/EEEEEE/999999?text=Preview+Gambar"
                                 alt="Preview" class="w-100 rounded-3" style="height: 200px; object-fit: cover;">
                        </div>
                        <input type="file" name="gambar" id="gambar" accept=".jpg,.jpeg,.png"
                               class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format jpg, jpeg, png. Maksimal 2 MB.</div>
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-maroon"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Preview gambar sebelum diunggah
        $('#gambar').on('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                $('#previewGambar').attr('src', URL.createObjectURL(file));
            }
        });
    });
</script>
@endpush