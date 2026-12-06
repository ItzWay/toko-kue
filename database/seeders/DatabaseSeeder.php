<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password disimpan dengan Hash)
        User::updateOrCreate(
            ['email' => 'admin@tokokue.test'],
            ['name' => 'Admin Toko Kue', 'password' => Hash::make('admin12345')]
        );

        CompanyProfile::firstOrCreate([], [
            'name' => 'Manis Hari Ini Bakery',
            'tagline' => 'Kue segar, dipanggang setiap pagi.',
            'about' => 'Manis Hari Ini Bakery adalah toko kue rumahan di Jakarta yang memanggang kue setiap pagi dengan mentega asli dan bahan pilihan. Kami melayani pesanan kue ulang tahun, kue kering, dan roti harian.',
            'vision' => 'Menjadi toko kue pilihan keluarga yang menghadirkan rasa rumahan di setiap perayaan.',
            'address' => 'Jl. Melati No. 12, Jakarta Selatan',
            'phone' => '0812-3456-7890',
            'email' => 'halo@manishariini.test',
            'instagram' => '@manishariini',
            'opening_hours' => 'Setiap hari, 07.00 - 20.00 WIB',
        ]);

        $products = [
            ['Brownies Cokelat Fudgy', 'Brownies', 'Brownies lembut dengan cokelat Belgia dan topping kacang almond.', 55000],
            ['Kue Ulang Tahun Red Velvet', 'Kue Ulang Tahun', 'Red velvet tiga lapis dengan cream cheese frosting. Diameter 18 cm.', 245000],
            ['Croissant Butter', 'Roti', 'Croissant renyah berlapis dengan mentega impor.', 22000],
            ['Nastar Premium (toples)', 'Kue Kering', 'Nastar selai nanas buatan sendiri, isi 500 gram.', 120000],
            ['Cheesecake Blueberry', 'Cake', 'Cheesecake panggang dengan saus blueberry segar.', 38000],
        ];
        foreach ($products as [$name, $cat, $desc, $price]) {
            Product::firstOrCreate(['name' => $name], [
                'category' => $cat, 'description' => $desc, 'price' => $price, 'is_available' => true,
            ]);
        }

        Article::firstOrCreate(['slug' => 'tips-menyimpan-kue-ulang-tahun'], [
            'title' => 'Tips Menyimpan Kue Ulang Tahun agar Tetap Segar',
            'excerpt' => 'Kue ulang tahun dengan krim butuh perlakuan khusus. Ini cara menyimpannya sampai hari perayaan.',
            'content' => "Simpan kue di dalam kulkas pada suhu 4 derajat Celsius dalam wadah tertutup.\n\nKeluarkan kue 30 menit sebelum dipotong supaya teksturnya kembali lembut.\n\nHindari menyimpan kue di dekat makanan berbau tajam seperti bawang atau durian.",
        ]);
    }
}
