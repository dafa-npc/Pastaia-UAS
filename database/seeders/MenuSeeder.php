<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'gambar'    => 'images/menu/spaghetti-carbonara.jpg',
                'nama_menu' => 'Spaghetti Carbonara',
                'kategori'  => 'Spaghetti',
                'harga'     => 45000,
                'deskripsi' => 'Spaghetti dengan saus krim telur, keju parmesan, dan potongan smoked beef yang gurih.',
            ],
            [
                'gambar'    => 'images/menu/spaghetti-bolognese.jpg',
                'nama_menu' => 'Spaghetti Bolognese',
                'kategori'  => 'Spaghetti',
                'harga'     => 42000,
                'deskripsi' => 'Spaghetti dengan saus tomat dan daging sapi cincang yang dimasak perlahan, ditaburi keju.',
            ],
            [
                'gambar'    => 'images/menu/spaghetti-aglio-olio.jpg',
                'nama_menu' => 'Spaghetti Aglio e Olio',
                'kategori'  => 'Spaghetti',
                'harga'     => 38000,
                'deskripsi' => 'Spaghetti dengan minyak zaitun, bawang putih, cabai kering, dan peterseli.',
            ],
            [
                'gambar'    => 'images/menu/fettuccine-alfredo.jpg',
                'nama_menu' => 'Fettuccine Alfredo',
                'kategori'  => 'Fettuccine',
                'harga'     => 47000,
                'deskripsi' => 'Fettuccine dengan saus krim putih lembut, keju parmesan, dan potongan ayam panggang.',
            ],
            [
                'gambar'    => 'images/menu/fettuccine-mushroom.jpg',
                'nama_menu' => 'Fettuccine Creamy Mushroom',
                'kategori'  => 'Fettuccine',
                'harga'     => 46000,
                'deskripsi' => 'Fettuccine dengan saus krim jamur champignon yang kaya rasa.',
            ],
            [
                'gambar'    => 'images/menu/penne-arrabbiata.jpg',
                'nama_menu' => 'Penne Arrabbiata',
                'kategori'  => 'Penne',
                'harga'     => 40000,
                'deskripsi' => 'Penne dengan saus tomat pedas, bawang putih, dan cabai merah untuk pecinta rasa pedas.',
            ],
            [
                'gambar'    => 'images/menu/baked-lasagna.jpg',
                'nama_menu' => 'Baked Lasagna',
                'kategori'  => 'Baked Pasta',
                'harga'     => 55000,
                'deskripsi' => 'Lembaran pasta berlapis daging sapi, saus bechamel, dan keju mozzarella yang dipanggang.',
            ],
            [
                'gambar'    => 'images/menu/iced-lemon-tea.jpg',
                'nama_menu' => 'Iced Lemon Tea',
                'kategori'  => 'Beverages',
                'harga'     => 15000,
                'deskripsi' => 'Teh dingin segar dengan perasan lemon, cocok menemani hidangan pasta.',
            ],
        ];

        foreach ($data as $item) {
            Menu::create($item);
        }
    }
}