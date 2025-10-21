<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Wali;

class RelasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mahasiswa = Mahasiswa::create(
            [
                'nama' => 'Ryujin Raditya', 
                'nim' => '777777'
            ]
        );

        Wali::create(
            [
                'nama' => 'Park Jonggun', 
                'id_mahasiswa' => $mahasiswa->id
            ]
        );
    }
}
