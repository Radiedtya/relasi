@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control">
        </div>

        <div class="mb-3">
            <label for="id_dosen">Dosen Pembimbing</label>
            <select name="id_dosen" id="id_dosen" class="form-control">
                <option value="">-- Pilih Dosen --</option>
                @foreach ($dosen as $dsn)
                    {{-- sesuaikan kolomnya, kalau primary key-nya id maka pakai $dsn->id --}}
                    <option value="{{ $dsn->id }}">{{ $dsn->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Hobi</label><br>
            @foreach ($hobi as $hb)
                {{-- sesuaikan juga primary key di tabel hobi --}}
                <label>
                    <input type="checkbox" name="id_hobi[]" value="{{ $hb->id }}">
                    {{ $hb->nama_hobi }}
                </label><br>
            @endforeach
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection