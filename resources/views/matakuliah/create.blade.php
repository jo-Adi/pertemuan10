@extends('layouts.dashboard')

@section('title', 'Tambah Mata Kuliah')

@section('content')

<style>
    .form-card {
        background: #fff;
        padding: 30px;
        border-radius: 14px;
        max-width: 650px;
        margin: auto;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: .3s;
    }
    .form-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .form-title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 25px;
        color: #333;
    }

    label {
        font-weight: 600;
        color: #444;
        margin-bottom: 5px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ccc;
        transition: .2s;
        margin-bottom: 18px;
    }
    .form-control:focus {
        border-color: #4ca3ff;
        box-shadow: 0 0 5px rgba(76,163,255,0.4);
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #15d4fa;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        color: #fff;
        font-size: 16px;
        transition: .2s;
    }
    .btn-submit:hover {
        background: #0bb8df;
        cursor: pointer;
    }
</style>

<div class="form-card">
    <div class="form-title">Tambah Mata Kuliah</div>

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf

        <label>Kode Mata Kuliah:</label>
        <input type="text" name="kode" class="form-control" placeholder="Contoh: MK001" required>

        <label>Nama Mata Kuliah:</label>
        <input type="text" name="nama_matakuliah" class="form-control" placeholder="Contoh: Pemrograman Web" required>

        <label>Jumlah SKS:</label>
        <input type="number" name="sks" class="form-control" placeholder="Contoh: 3" required>

        <button type="submit" class="btn-submit">Simpan</button>
    </form>
</div>

@endsection