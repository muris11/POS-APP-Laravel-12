<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakker = Faker::create('id_ID');
        for ($i = 0; $i < 5; $i++) {
            Kategori::create([
                'nama_kategori' => $fakker->sentence(2),
                'slug' => $fakker->slug(),
                'deskripsi' => $fakker->paragraph(3),
            ]);
        }
    }
}
