<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Hobi;



class HobiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat beberapa data hobi
        $hobi1 = Hobi::create(['nama_hobi' => 'Membaca']);
        $hobi2 = Hobi::create(['nama_hobi' => 'Bersepeda']);
        $hobi3 = Hobi::create(['nama_hobi' => 'Memasak']);
        $hobi4 = Hobi::create(['nama_hobi' => 'Bermain Musik']);

        // ambil semua mahasiswa
        $mahasiswas = Mahasiswa::all();

        // Assign hobi ke mahasiswa secara acak
        foreach ($mahasiswas as $mahasiswa) {
            $randomHobi = [$hobi1->id, $hobi2->id, $hobi3->id, $hobi4->id];
            shuffle($randomHobi);
            $mahasiswa->hobis()->attach(array_slice($randomHobi, 0, rand(1, 3)));
        }
    }
}
