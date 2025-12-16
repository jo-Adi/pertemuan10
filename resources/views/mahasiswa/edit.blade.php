@extends('layouts.dashboard')

@section('title', 'Edit Mahasiswa')

@section('content')

<style>
    .form-card {
        background: white;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #444;
    }
    .input-field, select {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-bottom: 15px;
        transition: 0.2s ease;
    }
    .input-field:focus, select:focus {
        border-color: #6E8EF5;
        box-shadow: 0 0 4px rgba(110,142,245,0.5);
    }
    .checkbox-box {
        padding: 15px;
        background: #f8f9ff;
        border-radius: 10px;
        border: 1px solid #ddd;
        max-height: 180px;
        overflow-y: auto;
    }
    .submit-btn {
        padding: 12px 20px;
        background: linear-gradient(90deg, #6E8EF5, #4D73F3);
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .submit-btn:hover {
        background: linear-gradient(90deg, #587CF0, #3D63E7);
    }
</style>

<div class="form-card">

    <h2 style="margin-bottom: 25px; font-weight:700; color:#333;">✏ Edit Mahasiswa</h2>

    <form 
        action="{{ route('mahasiswa.update', $mahasiswa->id) }}" 
        method="POST" 
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        {{-- NAMA --}}
        <label>Nama</label>
        <input 
            type="text" 
            name="nama" 
            class="input-field"
            value="{{ old('nama', $mahasiswa->nama) }}"
            required
        >
        @error('nama') <p style="color:red;">{{ $message }}</p> @enderror

        {{-- NIM --}}
        <label>NIM</label>
        <input 
            type="text"
            name="nim"
            class="input-field"
            value="{{ old('nim', $mahasiswa->nim) }}"
            required
        >
        @error('nim') <p style="color:red;">{{ $message }}</p> @enderror

        {{-- JURUSAN --}}
        <label>Jurusan</label>
        <select name="jurusan_id" class="input-field" required>
            <option value="">-- Pilih Jurusan --</option>

            @foreach ($jurusan as $j)
                <option 
                    value="{{ $j->id }}" 
                    {{ old('jurusan_id', $mahasiswa->jurusan_id) == $j->id ? 'selected' : '' }}
                >
                    {{ $j->nama_jurusan }} ({{ $j->jenjang_pendidikan }})
                </option>
            @endforeach
        </select>
        @error('jurusan_id') <p style="color:red;">{{ $message }}</p> @enderror

        {{-- MATA KULIAH MULTIPLE --}}
        <label>Mata Kuliah</label>

        <div class="checkbox-box">
            @php
                $selectedMK = old('mata_kuliah_id', $mahasiswa->mataKuliah->pluck('id')->toArray());
            @endphp

            @foreach ($mataKuliah as $mk)
                <div style="margin-bottom: 8px;">
                    <input 
                        type="checkbox" 
                        name="mata_kuliah_id[]" 
                        value="{{ $mk->id }}"
                        {{ in_array($mk->id, $selectedMK) ? 'checked' : '' }}
                    >
                    <label>{{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)</label>
                </div>
            @endforeach
        </div>

        {{-- FOTO --}}
        <label style="margin-top:15px;">Foto</label>
        <input type="file" name="foto" class="input-field">

        @if ($mahasiswa->foto)
            <p style="margin-top:10px;">Foto Saat Ini:</p>
            <img 
                src="{{ asset('foto_mahasiswa/' . $mahasiswa->foto) }}" 
                width="120"
                style="border-radius: 8px; margin-top:5px;"
            >
        @endif

        {{-- BUTTON --}}
        <div style="margin-top: 25px;">
            <button type="submit" class="submit-btn">💾 Update Data</button>
        </div>

    </form>

</div>

@endsection
<style>
    .form-card {
        background: #f7f9fc;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: auto;
    }
        .form-title {
            font-size: 24px;
            font-weight: 700;
        }
    </style>