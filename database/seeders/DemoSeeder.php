<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Shelf;
use App\Models\Book;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Buat kategori contoh
        $categories = ['Teknologi', 'Sains', 'Novel', 'Sejarah'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // Buat rak contoh
        for ($i=1; $i<=5; $i++) {
            Shelf::create(['name' => 'Rak '.$i]);
        }

        // Buat buku dummy (pakai factory)
        Book::factory(20)->create();
    }
}

// namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class DemoSeeder extends Seeder
// {
// public function run(): void {
//     $admin = \App\Models\User::firstOrCreate(
//         ['email' => 'admin@local.test'],
//         ['name'=>'Administrator','password'=>bcrypt('password'),'is_admin'=>1]
//     );

//     $cats = ['Ekonomi & Bisnis','Hukum','Kedokteran','Ilmu Komputer','Teknik'];
//     foreach($cats as $c){ \App\Models\Category::firstOrCreate(['name'=>$c]); }

//     foreach(['A-01','A-02','B-01','B-02'] as $s){
//         \App\Models\Shelf::firstOrCreate(['name'=>$s]);
//     }

//     \App\Models\Book::factory()->count(20)->create();
// }
// }
