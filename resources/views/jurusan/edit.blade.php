@extends('layouts.dashboard')

@section('title', 'Edit Jurusan')

@section('content')

<style>
    .form-card {
        width: 100%;
        max-width: 600px;
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        margin: auto;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        animation: fadeIn .4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-title {
        font-size: 26px;
        font-weight: bold;
        color: #333;
        margin-bottom: 25px;
        text-align: center;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #444;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #dcdcdc;
        font-size: 15px;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #15d4fa;
        box-shadow: 0 0 6px rgba(21, 212, 250, .3);
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #15d4fa;
        color: white;
        border-radius: 10px;
        font-weight: bold;
        border: none;
        font-size: 16px;
        transition: .2s;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background: #0ebad8;
        transform: translateY(-2px);
    }

    .btn-back {
        display: block;
        width: 100%;
        padding: 12px;
        background: #777;
        color: white;
        border-radius: 10px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        margin-top: 12px;
        transition: .2s;
    }
    .btn-back:hover {
        background: #5b5b5b;
        transform: translateY(-2px);
    }
</style>

<div class="form-card">

    <div class="form-title">Edit Jurusan</div>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Jurusan -->
        <div class="form-group">
            <label>Nama Jurusan:</label>
            <input type="text" name="nama_jurusan" 
                   class="form-control" 
                   value="{{ $jurusan->nama_jurusan }}"
                   required>
        </div>

        <!-- Jenjang Pendidikan -->
        <div class="form-group">
            <label>Jenjang Pendidikan:</label>
            <select name="jenjang_pendidikan" class="form-control" required>
                <option value="">-- Pilih Jenjang --</option>
                <option value="D3" {{ $jurusan->jenjang_pendidikan == 'D3' ? 'selected' : '' }}>D3</option>
                <option value="D4" {{ $jurusan->jenjang_pendidikan == 'D4' ? 'selected' : '' }}>D4</option>
                <option value="S1" {{ $jurusan->jenjang_pendidikan == 'S1' ? 'selected' : '' }}>S1</option>
                <option value="S2" {{ $jurusan->jenjang_pendidikan == 'S2' ? 'selected' : '' }}>S2</option>
            </select>
        </div>

        <!-- Tombol Simpan -->
        <button type="submit" class="btn-submit">Simpan Perubahan</button>

        <!-- Tombol Kembali -->
        <a href="{{ route('jurusan.index') }}" class="btn-back">Kembali</a>

    </form>
</div>

@endsection