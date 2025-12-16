<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = MataKuliah::all();
        return view('matakuliah.index', compact('data'));
    }

    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama_matakuliah' => 'required',
            'sks' => 'required|numeric',
        ]);

        MataKuliah::create([
            'kode' => $request->kode,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks' => $request->sks,
        ]);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = MataKuliah::findOrFail($id);
        return view('matakuliah.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama_matakuliah' => 'required',
            'sks' => 'required|numeric',
        ]);

        MataKuliah::findOrFail($id)->update([
            'kode' => $request->kode,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks' => $request->sks,
        ]);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();

        return redirect()->route('matakuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }
}