<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $table = 'menus';

    protected $primaryKey = 'id_menu';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
    ];

    // Daftar kategori yang diperbolehkan
    public const KATEGORI = [
        'Spaghetti',
        'Fettuccine',
        'Penne',
        'Baked Pasta',
        'Beverages',
    ];

    // Gambar cadangan jika terjadi error saat memuat gambar (offline / URL mati)
    public const PLACEHOLDER = 'https://placehold.co/800x600/7C1D1D/FFFFFF?text=La+Pastaia';

    // ID foto Unsplash per kategori, dipakai bila file gambar tidak ditemukan
    private const FOTO_DEFAULT = [
        'Spaghetti'   => ['photo-1621996346565-e3dbc646d9a9', 'photo-1473093295043-cdd812d0e601', 'photo-1563379926898-05f4575a45d8'],
        'Fettuccine'  => ['photo-1555949258-eb67b1ef0ceb', 'photo-1595295333158-4742f28fbd85'],
        'Penne'       => ['photo-1551183053-bf91a1d81141', 'photo-1473093295043-cdd812d0e601'],
        'Baked Pasta' => ['photo-1574894709920-11b28e7367e3', 'photo-1551183053-bf91a1d81141'],
        'Beverages'   => ['photo-1556679343-c7306c1976bc'],
    ];

    // $menu->gambar_path
    // Lokasi file gambar di komputer (path absolut), atau null jika file tidak ada.
    // Mendukung 2 sumber:
    //   1) hasil upload admin  -> storage/app/public/menus/xxx.jpg
    //   2) file manual di public -> public/images/menu/xxx.jpg (ditulis 'images/menu/xxx.jpg' di database)
    public function getGambarPathAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (Storage::disk('public')->exists($this->gambar)) {
            return Storage::disk('public')->path($this->gambar);
        }

        $publik = public_path($this->gambar);

        return is_file($publik) ? $publik : null;
    }

    // $menu->gambar_url (untuk tampilan web)
// $menu->gambar_url (untuk tampilan web)
    public function getGambarUrlAttribute(): string
    {
        if (str_starts_with($this->gambar ?? '', 'data:image')) {
            return $this->gambar;
        }

        if ($this->gambar) {
            if (Storage::disk('public')->exists($this->gambar)) {
                return asset('storage/' . $this->gambar);
            }

            if (is_file(public_path($this->gambar))) {
                return asset($this->gambar);
            }
        }

        // Tidak ada file: pakai foto pasta Unsplash sesuai kategori
        $daftar = self::FOTO_DEFAULT[$this->kategori] ?? self::FOTO_DEFAULT['Spaghetti'];
        $id     = $daftar[((int) $this->getKey()) % count($daftar)];

        return 'https://images.unsplash.com/' . $id . '?auto=format&fit=crop&w=800&q=80';
    }

    // $menu->gambar_base64 (untuk PDF)
    // DomPDF paling aman membaca gambar berbentuk data URI (base64).
    // Hanya jpg/jpeg/png. Mengembalikan null jika tidak ada file lokal.
    public function getGambarBase64Attribute(): ?string
    {
        $path = $this->gambar_path;

        if (! $path) {
            return null;
        }

        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png'         => 'image/png',
            default       => null,
        };

        if (! $mime) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    // $menu->gambar_fallback (dipakai pada atribut onerror di <img>)
    public function getGambarFallbackAttribute(): string
    {
        return self::PLACEHOLDER;
    }

    // $menu->harga_rupiah
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // $menu->kategori_badge : kelas warna badge Bootstrap per kategori
    public function getKategoriBadgeAttribute(): string
    {
        return match ($this->kategori) {
            'Spaghetti'   => 'bg-danger-subtle text-danger-emphasis',
            'Fettuccine'  => 'bg-warning-subtle text-warning-emphasis',
            'Penne'       => 'bg-success-subtle text-success-emphasis',
            'Baked Pasta' => 'bg-primary-subtle text-primary-emphasis',
            'Beverages'   => 'bg-info-subtle text-info-emphasis',
            default       => 'bg-secondary-subtle text-secondary-emphasis',
        };
    }
}