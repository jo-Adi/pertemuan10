<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // PAKAI $mahasiswas (plural) -> agar match dengan Blade
        $mahasiswas = Mahasiswa::with(['jurusan', 'mataKuliah'])->get();

        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        $mataKuliah = MataKuliah::all();

        return view('mahasiswa.create', compact('jurusan', 'mataKuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'jurusan_id' => 'required',
            'mata_kuliah_id' => 'required|array',
            'foto' => 'image|mimes:jpg,png,jpeg',
        ]);

        // Upload Foto
        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = time() . '-' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads/mahasiswa'), $fotoName);
        }

        // SIMPAN DATA
        $mahasiswa = Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan_id' => $request->jurusan_id,
            'foto' => $fotoName,
        ]);

        // SIMPAN RELASI MANY TO MANY
        $mahasiswa->mataKuliah()->sync($request->mata_kuliah_id);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusan = Jurusan::all();
        $mataKuliah = MataKuliah::all();

        return view('mahasiswa.edit', compact('mahasiswa', 'jurusan', 'mataKuliah'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'jurusan_id' => 'required',
            'mata_kuliah_id' => 'required|array',
            'foto' => 'image|mimes:jpg,png,jpeg',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        // UPDATE FOTO BARU
        if ($request->hasFile('foto')) {
            $fotoName = time() . '-' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads/mahasiswa'), $fotoName);

            // hapus foto lama
            if ($mahasiswa->foto && file_exists(public_path('uploads/mahasiswa/' . $mahasiswa->foto))) {
                unlink(public_path('uploads/mahasiswa/' . $mahasiswa->foto));
            }

            $mahasiswa->foto = $fotoName;
            $mahasiswa->save();
        }

        // UPDATE DATA
        $mahasiswa->update([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan_id' => $request->jurusan_id,
        ]);

        // UPDATE RELASI MANY TO MANY
        $mahasiswa->mataKuliah()->sync($request->mata_kuliah_id);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // HAPUS FOTO
        if ($mahasiswa->foto && file_exists(public_path('uploads/mahasiswa/' . $mahasiswa->foto))) {
            unlink(public_path('uploads/mahasiswa/' . $mahasiswa->foto));
        }

        // HAPUS RELASI
        $mahasiswa->mataKuliah()->detach();

        // HAPUS DATA
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
}