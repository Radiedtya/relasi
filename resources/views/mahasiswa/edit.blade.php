@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}">
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}">
        </div>

        <div class="mb-3">
            <label for="id_dosen">Dosen Pembimbing</label>
            <select name="id_dosen" id="id_dosen" class="form-control">
                <option value="">-- Pilih Dosen --</option>
                @foreach ($dosen as $dsn)
                    <option value="{{ $dsn->id }}" {{ $dsn->id == $mahasiswa->id_dosen ? 'selected' : ''}}>
                        {{ $dsn->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Hobi</label><br>
            @foreach ($hobi as $hb)
                <label>
                    <input 
                        type="checkbox" 
                        name="id_hobi[]" 
                        value="{{ $hb->id }}"
                        {{ in_array($hb->id, $mahasiswa->hobis->pluck('id')->toArray()) ? 'checked' : '' }}>
                    {{ $hb->nama_hobi }}
                </label><br>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection