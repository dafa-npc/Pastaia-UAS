@extends('layouts.public')

@section('title', 'Katalog Menu - La Pastaia')

{{-- Tombol keranjang di navbar --}}
@section('navbar_cart')
    <button type="button" class="btn btn-light position-relative" data-bs-toggle="offcanvas"
            data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
        <i class="bi bi-cart3 text-maroon"></i>
        <span class="d-none d-sm-inline ms-1">Keranjang Pesanan</span>
        <span id="cartBadge"
              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark d-none">0</span>
    </button>
@endsection

@section('content')

    {{-- Header singkat --}}
    <div class="rounded-4 p-4 mb-4 text-white shadow-sm"
         style="background: linear-gradient(135deg, #7C1D1D 0%, #a63232 100%);">
        <h3 class="fw-bold mb-1">Katalog &amp; Pemesanan Menu</h3>
        <p class="mb-0 opacity-75">
            Pilih menu favoritmu, tekan <strong>+ Pesan</strong>, lalu tunjukkan struk digital ke kasir.
        </p>
    </div>

    {{-- Filter, pencarian, dan sorting --}}
    <form action="{{ route('katalog.index') }}" method="GET" id="filterForm" class="mb-3">
        <input type="hidden" name="kategori" id="inputKategori" value="{{ request('kategori') }}">

        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama menu..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-maroon">Cari</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-sort-down"></i></span>
                    <select name="urut" id="selectUrut" class="form-select">
                        <option value="terbaru"  {{ $urut === 'terbaru'  ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ $urut === 'termurah' ? 'selected' : '' }}>Termurah</option>
                        <option value="termahal" {{ $urut === 'termahal' ? 'selected' : '' }}>Termahal</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Pill filter kategori --}}
        <div class="d-flex flex-wrap gap-2">
            <button type="button" data-kategori=""
                    class="btn btn-pill rounded-pill btn-sm px-3 {{ request('kategori') ? 'btn-outline-maroon' : 'btn-maroon' }}">
                Semua
            </button>
            @foreach ($kategoris as $kategori)
                <button type="button" data-kategori="{{ $kategori }}"
                        class="btn btn-pill rounded-pill btn-sm px-3 {{ request('kategori') === $kategori ? 'btn-maroon' : 'btn-outline-maroon' }}">
                    {{ $kategori }}
                </button>
            @endforeach
        </div>
    </form>

    <p class="text-muted small mb-3">
        Menampilkan {{ $menus->firstItem() ?? 0 }}&ndash;{{ $menus->lastItem() ?? 0 }} dari {{ $menus->total() }} menu
    </p>

    {{-- Grid kartu menu --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($menus as $menu)
            <div class="col">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden menu-card"
                     data-id="{{ $menu->id_menu }}"
                     data-nama="{{ $menu->nama_menu }}"
                     data-kategori="{{ $menu->kategori }}"
                     data-harga="{{ $menu->harga }}"
                     data-deskripsi="{{ $menu->deskripsi }}"
                     data-gambar="{{ $menu->gambar_url }}">

                    <img src="{{ $menu->gambar_url }}" class="card-img-top" alt="{{ $menu->nama_menu }}"
                         style="height: 200px; object-fit: cover;"
                         onerror="this.onerror=null;this.src='{{ $menu->gambar_fallback }}';">

                    <div class="card-body">
                        <span class="badge rounded-pill {{ $menu->kategori_badge }} mb-2">{{ $menu->kategori }}</span>
                        <h5 class="card-title fw-semibold">{{ $menu->nama_menu }}</h5>
                        <p class="card-text text-muted small mb-0">
                            {{ \Illuminate\Support\Str::limit($menu->deskripsi, 80) }}
                        </p>
                    </div>

                    <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
                        <div class="fs-5 fw-bold text-maroon mb-2">{{ $menu->harga_rupiah }}</div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-maroon btn-sm flex-fill btn-detail">
                                <i class="bi bi-eye me-1"></i>Detail
                            </button>
                            <button type="button" class="btn btn-maroon btn-sm flex-fill btn-add">
                                <i class="bi bi-plus-lg me-1"></i>Pesan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning rounded-4">
                    <i class="bi bi-emoji-frown me-1"></i> Menu tidak ditemukan. Coba kata kunci atau kategori lain.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination Laravel --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $menus->links() }}
    </div>

    {{-- ===================== MODAL DETAIL MENU ===================== --}}
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-6">
                        <img id="detailGambar" src="" alt="" class="w-100 h-100"
                             style="min-height: 260px; max-height: 420px; object-fit: cover;">
                    </div>
                    <div class="col-md-6 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start">
                            <span id="detailKategori" class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis mb-2"></span>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <h4 id="detailNama" class="fw-bold"></h4>
                        <div id="detailHarga" class="fs-4 fw-bold text-maroon mb-3"></div>
                        <h6 class="fw-semibold">Deskripsi</h6>
                        <p id="detailDeskripsi" class="text-muted"></p>
                        <button type="button" id="btnDetailPesan" class="btn btn-maroon mt-auto">
                            <i class="bi bi-plus-lg me-1"></i> Pesan Menu Ini
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== OFFCANVAS KERANJANG ===================== --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas"
         aria-labelledby="cartTitle" style="--bs-offcanvas-width: 420px;">
        <div class="offcanvas-header text-white" style="background-color: #7C1D1D;">
            <h5 class="offcanvas-title" id="cartTitle"><i class="bi bi-cart3 me-2"></i>Keranjang Pesanan</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column p-0">
            {{-- Daftar item --}}
            <div id="cartItems" class="flex-grow-1 overflow-auto p-3"></div>

            {{-- Form pemesan & ringkasan biaya --}}
            <div class="border-top p-3 bg-light">
                <form id="formPemesan" onsubmit="return false;" novalidate>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label for="inputNama" class="form-label small fw-semibold mb-1">Nama Pemesan</label>
                            <input type="text" id="inputNama" class="form-control" placeholder="Nama Anda" maxlength="50">
                            <div class="invalid-feedback">Nama wajib diisi.</div>
                        </div>
                        <div class="col-4">
                            <label for="inputMeja" class="form-label small fw-semibold mb-1">No. Meja</label>
                            <input type="number" id="inputMeja" class="form-control" min="1" placeholder="1">
                            <div class="invalid-feedback">Isi no. meja.</div>
                        </div>
                    </div>
                </form>

                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal</span><span id="cartSubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">PPN (10%)</span><span id="cartPpn">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between fs-5 fw-bold border-top pt-2 mt-2">
                        <span>Total Bayar</span><span id="cartTotal" class="text-maroon">Rp 0</span>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-3">
                    <button type="button" id="btnKonfirmasi" class="btn btn-maroon" disabled>
                        <i class="bi bi-receipt me-1"></i> Konfirmasi Pesanan
                    </button>
                    <button type="button" id="btnResetCart" class="btn btn-outline-secondary btn-sm" disabled>
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL STRUK DIGITAL ===================== --}}
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-0 pb-0 flex-column align-items-center text-center">
                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                    <h5 class="modal-title fw-bold">Pesanan Dikonfirmasi</h5>
                    <small class="text-muted">Tunjukkan struk digital ini ke kasir</small>
                </div>
                <div class="modal-body">
                    <div class="border rounded-3 p-3 bg-light">
                        <div class="text-center mb-2">
                            <div class="fw-bold text-maroon">La Pastaia</div>
                            <small class="text-muted">Struk Pesanan (Belum Dibayar)</small>
                        </div>
                        <hr class="my-2">
                        <table class="table table-sm table-borderless small mb-2">
                            <tr><td class="text-muted" style="width: 35%;">No. Pesanan</td><td id="rcNo" class="fw-semibold"></td></tr>
                            <tr><td class="text-muted">Waktu</td><td id="rcWaktu"></td></tr>
                            <tr><td class="text-muted">Pemesan</td><td id="rcNama"></td></tr>
                            <tr><td class="text-muted">No. Meja</td><td id="rcMeja"></td></tr>
                        </table>
                        <hr class="my-2">
                        <table class="table table-sm small mb-2">
                            <thead>
                                <tr><th>Menu</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                            </thead>
                            <tbody id="rcItems"></tbody>
                        </table>
                        <div class="small">
                            <div class="d-flex justify-content-between"><span>Subtotal</span><span id="rcSubtotal"></span></div>
                            <div class="d-flex justify-content-between"><span>PPN (10%)</span><span id="rcPpn"></span></div>
                            <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mt-2">
                                <span>Total Bayar</span><span id="rcTotal" class="text-maroon"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-pencil me-1"></i> Ubah Pesanan
                    </button>
                    <button type="button" id="btnSelesai" class="btn btn-maroon">
                        <i class="bi bi-check2 me-1"></i> Selesai &amp; Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== TOAST ===================== --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert"
             aria-live="assertive" aria-atomic="true" data-bs-delay="2000">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-cart-check me-1"></i><span id="toastMsg"></span></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    // ================= FILTER, PENCARIAN, SORTING =================
    $('.btn-pill').on('click', function () {
        $('#inputKategori').val($(this).data('kategori'));
        $('#filterForm').trigger('submit');
    });
    $('#selectUrut').on('change', function () {
        $('#filterForm').trigger('submit');
    });

    // ================= SIMULASI PESANAN (jQuery + localStorage) =================
    const KEY      = 'lapastaia_cart_v1';
    const PPN      = 0.10;
    const FALLBACK = @json(\App\Models\Menu::PLACEHOLDER);

    let cart = loadCart();
    let currentDetail = null;

    const detailModal  = new bootstrap.Modal(document.getElementById('detailModal'));
    const receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
    const cartToast    = bootstrap.Toast.getOrCreateInstance(document.getElementById('cartToast'));

    function loadCart() {
        try {
            const raw  = localStorage.getItem(KEY);
            const data = raw ? JSON.parse(raw) : [];
            return Array.isArray(data) ? data : [];
        } catch (e) { return []; }
    }
    function saveCart() {
        try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) { /* abaikan */ }
    }
    function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function hitung() {
        let subtotal = 0, qty = 0;
        cart.forEach(function (it) { subtotal += it.harga * it.qty; qty += it.qty; });
        const ppn = Math.round(subtotal * PPN);
        return { subtotal: subtotal, ppn: ppn, total: subtotal + ppn, qty: qty };
    }

    function renderCart() {
        const $list = $('#cartItems').empty();

        if (cart.length === 0) {
            $list.html(
                '<div class="text-center text-muted py-5">' +
                '<i class="bi bi-basket3 fs-1 d-block mb-2"></i>Keranjang masih kosong.<br>' +
                '<small>Tekan tombol "+ Pesan" pada menu.</small></div>'
            );
        }

        cart.forEach(function (it) {
            $list.append(
                '<div class="d-flex gap-3 align-items-center border-bottom pb-3 mb-3">' +
                    '<img src="' + esc(it.gambar) + '" alt="" width="64" height="64" class="rounded-3" style="object-fit:cover;" ' +
                         'onerror="this.onerror=null;this.src=\'' + FALLBACK + '\';">' +
                    '<div class="flex-grow-1">' +
                        '<div class="fw-semibold small">' + esc(it.nama) + '</div>' +
                        '<div class="text-muted small">' + rupiah(it.harga) + '</div>' +
                        '<div class="d-flex align-items-center gap-2 mt-1">' +
                            '<button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-qty" data-id="' + esc(it.id) + '" data-delta="-1"><i class="bi bi-dash"></i></button>' +
                            '<span class="fw-semibold">' + it.qty + '</span>' +
                            '<button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 btn-qty" data-id="' + esc(it.id) + '" data-delta="1"><i class="bi bi-plus"></i></button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="text-end">' +
                        '<div class="fw-bold small mb-2">' + rupiah(it.harga * it.qty) + '</div>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger btn-remove" data-id="' + esc(it.id) + '"><i class="bi bi-trash"></i></button>' +
                    '</div>' +
                '</div>'
            );
        });

        const h = hitung();
        $('#cartSubtotal').text(rupiah(h.subtotal));
        $('#cartPpn').text(rupiah(h.ppn));
        $('#cartTotal').text(rupiah(h.total));
        $('#cartBadge').text(h.qty).toggleClass('d-none', h.qty === 0);
        $('#btnKonfirmasi, #btnResetCart').prop('disabled', cart.length === 0);
    }

    function addToCart(item) {
        const found = cart.find(function (x) { return x.id === item.id; });
        if (found) {
            found.qty = Math.min(found.qty + 1, 99);
        } else {
            cart.push({ id: item.id, nama: item.nama, harga: item.harga, gambar: item.gambar, qty: 1 });
        }
        saveCart();
        renderCart();
        $('#toastMsg').text(item.nama + ' ditambahkan ke keranjang');
        cartToast.show();
    }

    function ambilItem($card) {
        return {
            id:        String($card.attr('data-id')),
            nama:      $card.attr('data-nama'),
            kategori:  $card.attr('data-kategori'),
            harga:     parseInt($card.attr('data-harga'), 10) || 0,
            deskripsi: $card.attr('data-deskripsi'),
            gambar:    $card.attr('data-gambar')
        };
    }

    function resetPesanan() {
        cart = [];
        saveCart();
        renderCart();
        $('#formPemesan')[0].reset();
        $('#inputNama, #inputMeja').removeClass('is-invalid');
    }

    // Tombol + Pesan pada kartu
    $('.btn-add').on('click', function () {
        addToCart(ambilItem($(this).closest('.menu-card')));
    });

    // Tombol Detail -> isi & buka modal
    $('.btn-detail').on('click', function () {
        currentDetail = ambilItem($(this).closest('.menu-card'));
        $('#detailGambar').attr('src', currentDetail.gambar).attr('alt', currentDetail.nama)
            .off('error').on('error', function () { $(this).off('error').attr('src', FALLBACK); });
        $('#detailKategori').text(currentDetail.kategori);
        $('#detailNama').text(currentDetail.nama);
        $('#detailHarga').text(rupiah(currentDetail.harga));
        $('#detailDeskripsi').text(currentDetail.deskripsi);
        detailModal.show();
    });

    // Pesan dari dalam modal detail
    $('#btnDetailPesan').on('click', function () {
        if (currentDetail) { addToCart(currentDetail); }
        detailModal.hide();
    });

    // Ubah jumlah (+ / -)
    $('#cartItems').on('click', '.btn-qty', function () {
        const id    = String($(this).data('id'));
        const delta = parseInt($(this).data('delta'), 10);
        const it    = cart.find(function (x) { return x.id === id; });
        if (!it) { return; }

        it.qty += delta;
        if (it.qty > 99) { it.qty = 99; }
        if (it.qty <= 0) { cart = cart.filter(function (x) { return x !== it; }); }

        saveCart();
        renderCart();
    });

    // Hapus item
    $('#cartItems').on('click', '.btn-remove', function () {
        const id = String($(this).data('id'));
        cart = cart.filter(function (x) { return x.id !== id; });
        saveCart();
        renderCart();
    });

    // Hilangkan status invalid saat mengetik
    $('#inputNama, #inputMeja').on('input', function () { $(this).removeClass('is-invalid'); });

    // Reset dari offcanvas
    $('#btnResetCart').on('click', function () {
        if (confirm('Kosongkan semua pesanan?')) { resetPesanan(); }
    });

    // Konfirmasi pesanan -> tampilkan struk
    $('#btnKonfirmasi').on('click', function () {
        const nama = $.trim($('#inputNama').val());
        const meja = parseInt($('#inputMeja').val(), 10);
        const mejaOk = Number.isInteger(meja) && meja > 0;

        $('#inputNama').toggleClass('is-invalid', nama === '');
        $('#inputMeja').toggleClass('is-invalid', !mejaOk);
        if (nama === '' || !mejaOk || cart.length === 0) { return; }

        const h   = hitung();
        const now = new Date();
        const tgl = now.getFullYear() + String(now.getMonth() + 1).padStart(2, '0') + String(now.getDate()).padStart(2, '0');

        $('#rcNo').text('LP-' + tgl + '-' + (Math.floor(Math.random() * 900) + 100));
        $('#rcWaktu').text(now.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }));
        $('#rcNama').text(nama);
        $('#rcMeja').text(meja);

        const $tbody = $('#rcItems').empty();
        cart.forEach(function (it) {
            $tbody.append(
                '<tr><td>' + esc(it.nama) + '<br><small class="text-muted">' + rupiah(it.harga) + '</small></td>' +
                '<td class="text-center">' + it.qty + '</td>' +
                '<td class="text-end">' + rupiah(it.harga * it.qty) + '</td></tr>'
            );
        });
        $('#rcSubtotal').text(rupiah(h.subtotal));
        $('#rcPpn').text(rupiah(h.ppn));
        $('#rcTotal').text(rupiah(h.total));

        // Tutup offcanvas dulu, baru buka modal struk
        $('#cartOffcanvas').one('hidden.bs.offcanvas', function () { receiptModal.show(); });
        bootstrap.Offcanvas.getOrCreateInstance(document.getElementById('cartOffcanvas')).hide();
    });

    // Selesai: kosongkan pesanan
    $('#btnSelesai').on('click', function () {
        resetPesanan();
        receiptModal.hide();
    });

    renderCart();
});
</script>
@endpush