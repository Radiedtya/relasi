@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="col-md-10 mx-auto">
        <h2 class="text-center mb-4">Halo Eloquent</h2>

        @foreach ($mahasiswa as $mhs)
            <div class="card mb-4 border rounded-3 shadow-sm p-3">
                <h3 class="fw-bold">
                    {{ $mhs->nama ?? '-' }}
                    <small class="text-muted">
                        ({{ $mhs->nim ?? 'NIM tidak tersedia' }})
                    </small>
                </h3>

                {{-- <p class="text-secondary">Kelas : <strong></strong></p> --}}

                <h5>Hobi :</h5>
                <ul>
                    @forelse ($mhs->hobis as $tampung)
                        <li>{{ $tampung->nama_hobi ?? '-' }}</li>
                    @empty
                        <li><em>Belum punya hobi</em></li>
                    @endforelse
                </ul>
                <hr class="">
                <div class="mt-3">
                    <ul>
                        <li>Nama Wali : <strong>{{ $mhs->wali->nama ?? '-' }}</strong></li>
                        <li>Dosen Pembimbing : <strong>{{ $mhs->dosen->nama ?? '-' }}</strong></li>
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
