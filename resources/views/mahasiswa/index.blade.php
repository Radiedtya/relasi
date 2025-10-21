@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between">
            <h1>Daftar Mahasiswa</h1>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-success"><h5>+ Mahasiswa</h5></a>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success mt-2">{{ session('success') }}</div>
            @endif
        
        
            <table class="table table-bordered">
                <thead class="table-dark text-center">
                    <tr>
                        <th>NAMA</th>
                        <th>NIM</th>
                        <th>DOSEN</th>
                        <th>WALI</th>
                        <th>HOBI</th>
                        <th width="200">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa as $mhs)
                        <tr>
                            <td>{{ $mhs->nama }}</td>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->dosen->nama ?? 'tidak memiliki dosen' }}</td>
                            <td>{{ $mhs->wali->nama ?? 'tidak memiliki wali' }}</td>
                            <td>
                                <ul>
                                    @forelse ($mhs->hobis as $hobi)
                                        <li>{{ $hobi->nama_hobi }}</li>
                                    @empty
                                        <li>tidal memiliki hobi</li>
                                    @endforelse
                                </ul>
                            </td>
                            <td class="d-flex flex-column gap-2">
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline d-flex flex-column">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection