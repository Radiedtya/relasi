<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Wali;
use App\Models\Dosen;
use App\Models\Hobi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // nampilin semua mahasiswa + relasi wali, dosen, hobi
        $mahasiswa = Mahasiswa::with(['wali', 'dosen', 'hobis'])->get();
        return view('mahasiswa.index', compact('mahasiswa'));
    }


    public function create()
    {
        // ambil semua dosen & hobi buat ditampilin di form create
        $dosen = Dosen::all();
        $hobi = Hobi::all();
        return view('mahasiswa.create', compact('dosen', 'hobi'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $data = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas',
            'id_dosen' => 'required',
            'id_hobi' => 'array',
        ]);

        // masukin data mahasiswa baru
        $mahasiswa = Mahasiswa::create([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'id_dosen' => $data['id_dosen'],
        ]);

        // kalo ada hobi, masukin ke tabel pivot
        if ($request->has('id_hobi')) {
            $mahasiswa->hobis()->attach($data['id_hobi']);
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambah!');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::with('dosen', 'hobis', 'wali')->findOrFail($id);
        $dosen = Dosen::all();
        $hobi = Hobi::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'dosen', 'hobi'));
    }


    public function update(Request $request, $id)
    {
        // dd($request->all());

        // $data = $request->validate([
        //     'nama' => 'required',
        //     'nim' => 'required|unique:mahasiswas,nim,' . $id,
        //     'id_dosen' => 'required',
        //     'id_hobi' => 'array',
        // ]);

        // $mahasiswa = Mahasiswa::findOrFail($id);
        // $mahasiswa->update($request->all());
        // return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate!');

        $data = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswas,nim,' . $id,
            'id_dosen' => 'required',
            'id_hobi' => 'array',
        ]);


        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'id_dosen' => $data['id_dosen'],
        ]);

        // update relasi hobi di pivot
        if ($request->has('id_hobi')) {
            $mahasiswa->hobis()->sync($data['id_hobi']);
        } else {
            $mahasiswa->hobis()->detach();
        }

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->hobis()->detach();
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }
}