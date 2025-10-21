@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="col-md-10 mx-auto">
        <h2 class="text-center mb-4">Halo Eloquent</h2>

        @foreach ($mahasiswa as $mhs)
            <div class="card mb-4 border rounded-3 shadow-sm p-3">
                <h3 class="fw-bold">
                    {{ $mhs->nama ?? 'tidak ada nama' }}
                    <small class="text-muted">
                        ({{ $mhs->nim ?? 'tidak ada nim' }})
                    </small>
                </h3>
                <h5>Hobi :</h5>
                <ul>
                    @forelse ($mhs->hobis as $tampung)
                        <li>{{ $tampung->nama_hobi ?? '-' }}</li>
                    @empty
                        <li><em>Belum punya hobi</em></li>
                    @endforelse
                </ul>
                <hr>
                <div class="mt-3">
                    <ul>
                        <li>Nama Wali : <strong>{{ $mhs->wali->nama ?? 'tidak memiliki wali' }}</strong></li>
                        <li>Dosen Pembimbing : <strong>{{ $mhs->dosen->nama ?? 'tidak memiliki dosen' }}</strong></li>
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
