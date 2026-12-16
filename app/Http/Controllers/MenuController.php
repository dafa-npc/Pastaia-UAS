<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    // READ: daftar data (DataTables) + statistik KPI
    public function index()
    {
        $menus = Menu::orderBy('id_menu')->get();

        $stats = [
            'total_menu'     => $menus->count(),
            'total_kategori' => $menus->pluck('kategori')->unique()->count(),
            'rata_harga'     => (int) round($menus->avg('harga') ?? 0),
            'termahal'       => $menus->sortByDesc('harga')->first(),
        ];

        return view('admin.menus.index', compact('menus', 'stats'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        $kategoris = Menu::KATEGORI;

        return view('admin.menus.create', compact('kategoris'));
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $validated['gambar'] = $request->file('gambar')->store('menus', 'public');

        Menu::create($validated);

        return redirect()->route('menus.index')
            ->with('success', 'Data menu berhasil ditambahkan.');
    }

    // READ: detail satu data
    public function show(Menu $menu)
    {
        return view('admin.menus.show', compact('menu'));
    }

    // UPDATE: tampilkan form edit
    public function edit(Menu $menu)
    {
        $kategoris = Menu::KATEGORI;

        return view('admin.menus.edit', compact('menu', 'kategoris'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate($this->rules(true), $this->messages());

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $validated['gambar'] = 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
        } else {
            // tidak upload gambar baru: pertahankan gambar lama
            unset($validated['gambar']);
        }

        $menu->update($validated);

        return redirect()->route('menus.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    // DELETE: hapus data beserta file gambarnya
    public function destroy(Menu $menu)
    {
    if ($menu->gambar && !str_starts_with($menu->gambar, 'data:image') && !str_starts_with($menu->gambar, 'images/')) {
        Storage::disk('public')->delete($menu->gambar);
    }

        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Data menu berhasil dihapus.');
    }

    // EXPORT PDF: laporan seluruh data menu
    public function exportPdf()
    {
        $menus = Menu::orderBy('id_menu')->get();

        $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-data-menu.pdf');
    }

    // Aturan validasi (gambar wajib saat create, opsional saat update)
    private function rules(bool $isUpdate = false): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'kategori'  => ['required', Rule::in(Menu::KATEGORI)],
            'harga'     => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar'    => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max'      => 'Nama menu maksimal 100 karakter.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori yang dipilih tidak valid.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.integer'      => 'Harga harus berupa angka bulat.',
            'harga.min'          => 'Harga tidak boleh bernilai negatif.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'gambar.required'    => 'Gambar wajib diunggah.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.mimes'       => 'Format gambar harus jpg, jpeg, atau png.',
            'gambar.max'         => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded'    => 'Gambar gagal diunggah. Pastikan ukuran maksimal 2 MB.',
        ];
    }
}