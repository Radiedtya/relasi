<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelasiController;
use App\Http\Controllers\MahasiswaController;
use App\Models\Wali;
use App\Models\Mahasiswa;
use App\Models\Hobi;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/one-to-one', [RelasiController::class, 'oneToOne']);
Route::get('/one-to-many', [RelasiController::class, 'oneToMany']);
Route::get('/many-to-many', [RelasiController::class, 'manyToMany']);

Route::get('/wali-ke-mahasiswa', function () {
    $wali = Wali::with('mahasiswa')->first();
    return "{$wali->nama} adalah wali dari {$wali->mahasiswa->nama}";
});

Route::get('/mahasiswa-ke-dosen', function () {
    $mhs = Mahasiswa::where('nim', '123456')->first();
    return "{$mhs->nama} dibimbing oleh {$mhs->dosen->nama}";
});

Route::get('/hobi/Memasak', function () {
    $hobi = Hobi::where('nama_hobi', 'Memasak')->first();
    foreach ($hobi->mahasiswas as $mhs) {
        echo $mhs->nama . '<br>';
    }
});

Route::get('eloquent', [RelasiController::class, 'eloquent']);
// buat crud
Route::resource('mahasiswa', MahasiswaController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::fallback(function () {
    return 'Halaman tidak ditemukan. <a href="/">Kembali ke Beranda</a>';
});