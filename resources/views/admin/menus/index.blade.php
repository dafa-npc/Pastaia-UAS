@extends('layouts.admin')

@section('title', 'Data Menu')
@section('page_title', 'Dashboard Data Menu')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')

    {{-- ===== Kartu Statistik KPI ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-danger-subtle text-danger"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="text-muted small">Total Menu</div>
                        <div class="fs-4 fw-bold">{{ $stats['total_menu'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-primary-subtle text-primary"><i class="bi bi-tags"></i></div>
                    <div>
                        <div class="text-muted small">Total Kategori</div>
                        <div class="fs-4 fw-bold">{{ $stats['total_kategori'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-success-subtle text-success"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <div class="text-muted small">Rata-rata Harga</div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($stats['rata_harga'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-trophy"></i></div>
                    <div class="overflow-hidden">
                        <div class="text-muted small">Menu Termahal</div>
                        @if ($stats['termahal'])
                            <div class="fw-bold text-truncate" title="{{ $stats['termahal']->nama_menu }}">
                                {{ $stats['termahal']->nama_menu }}
                            </div>
                            <div class="small text-maroon fw-semibold">{{ $stats['termahal']->harga_rupiah }}</div>
                        @else
                            <div class="fs-5 fw-bold">-</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Tabel DataTables ===== --}}
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0 fw-semibold">Daftar Menu Restoran</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('menus.create') }}" class="btn btn-maroon">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Menu
                </a>
                <a href="{{ route('menus.export-pdf') }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table id="tabelMenu" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>ID Menu</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $menu)
                            <tr>
                                <td>{{ $menu->id_menu }}</td>
                                <td>
                                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="thumb-menu"
                                         onerror="this.onerror=null;this.src='{{ $menu->gambar_fallback }}';">
                                </td>
                                <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                                <td><span class="badge rounded-pill {{ $menu->kategori_badge }}">{{ $menu->kategori }}</span></td>
                                <td data-order="{{ $menu->harga }}" class="fw-semibold text-nowrap">{{ $menu->harga_rupiah }}</td>
                                <td class="text-muted small">{{ \Illuminate\Support\Str::limit($menu->deskripsi, 45) }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('menus.show', $menu) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('menus.edit', $menu) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" title="Hapus"
                                            data-action="{{ route('menus.destroy', $menu) }}"
                                            data-nama="{{ $menu->nama_menu }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ===== Modal konfirmasi hapus ===== --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold mt-2">Hapus Menu?</h5>
                    <p class="text-muted mb-4">
                        Menu <strong id="deleteNama"></strong> beserta file gambarnya akan dihapus permanen.
                    </p>
                    <form id="formDelete" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function () {
            $('#tabelMenu').DataTable({
                order: [[0, 'desc']],
                columnDefs: [
                    { orderable: false, targets: [1, 6] } // kolom Gambar & Aksi tidak bisa diurutkan
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });

            // Modal konfirmasi hapus (delegasi agar tetap jalan di semua halaman DataTables)
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

            $('#tabelMenu').on('click', '.btn-delete', function () {
                $('#deleteNama').text($(this).data('nama'));
                $('#formDelete').attr('action', $(this).data('action'));
                deleteModal.show();
            });
        });
    </script>
@endpush