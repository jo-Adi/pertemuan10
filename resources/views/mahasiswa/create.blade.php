@extends('layouts.dashboard')

@section('title', 'Tambah Mahasiswa')

@section('content')

<div class="card">
    <h2 style="margin-bottom: 20px;">Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama --}}
        <label>Nama:</label>
        <input 
            type="text" 
            name="nama" 
            class="form-control" 
            required>

        {{-- NIM --}}
        <label style="margin-top: 10px;">NIM:</label>
        <input 
            type="text" 
            name="nim" 
            class="form-control" 
            required>

        {{-- Jurusan --}}
        <label style="margin-top: 10px;">Jurusan:</label>
        <select name="jurusan_id" class="form-control" required>
            <option value="">-- Pilih Jurusan --</option>
            @foreach ($jurusan as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>

        {{-- Mata Kuliah  --}}
        <label>Mata Kuliah:</label>
        <select name="mata_kuliah_id[]" class="form-control" multiple required>
         @foreach ($mataKuliah as $mk)
        <option value="{{ $mk->id }}">{{ $mk->nama_matakuliah }}</option>
         @endforeach
        </select>

        {{-- Foto --}}
        <label style="margin-top: 10px;">Foto:</label>
        <input 
            type="file" 
            name="foto" 
            class="form-control">

        {{-- Tombol --}}
        <button 
            type="submit" 
            style="margin-top:20px; padding:10px 20px; background:#15d4fa; border:none;">
            Simpan
        </button>

    </form>
</div>

@endsection
<style>
    .form-card {
        background: #c80606ff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        max-width: 500px;
        margin: auto;
    }
    .form-title {
        font-size: 24px;
        font-weight: 700;
    }