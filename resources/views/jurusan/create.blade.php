@extends('layouts.dashboard')

@section('title', 'Tambah Jurusan')

@section('content')
<style>
    .form-card {
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.08);
        max-width: 600px;
        margin: auto;
        transition: 0.3s ease;
    }
    .form-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .form-title {
        font-size: 23px;
        font-weight: bold;
        color: #333;
        margin-bottom: 25px;
    }
    .form-group label {
        font-weight: 600;
        margin-bottom: 5px;
        color: #444;
    }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.2s;
    }
    .form-control:focus {
        border-color: #4ca3ff;
        box-shadow: 0 0 5px rgba(76,163,255,0.4);
    }
    .btn-submit {
        background: #4ca3ff;
        border: none;
        padding: 12px 18px;
        color: white;
        border-radius: 8px;
        font-weight: bold;
        width: 100%;
        margin-top: 20px;
        transition: 0.2s;
    }
    .btn-submit:hover {
        background: #1e8bff;
        cursor: pointer;
    }
</style>

<div class="form-card">
    <div class="form-title">Tambah Jurusan</div>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label>Nama Jurusan:</label>
            <input 
                type="text" 
                name="nama_jurusan" 
                class="form-control" 
                placeholder="Contoh: Teknik Informatika"
                required>
        </div>

        <div class="form-group mb-3">
            <label>Jenjang Pendidikan:</label>
            <select 
                name="jenjang_pendidikan" 
                class="form-control" 
                required>
                
                <option value="">-- Pilih Jenjang --</option>
                <option value="D1">Diploma 1 (D1)</option>
                <option value="D2">Diploma 2 (D2)</option>
                <option value="D3">Diploma 3 (D3)</option>
                <option value="D4">Diploma 4 (D4)</option>
                <option value="S1">Sarjana (S1)</option>
                <option value="S2">Magister (S2)</option>
                <option value="S3">Doktor (S3)</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">
            Simpan Jurusan
        </button>
    </form>
</div>
@endsection