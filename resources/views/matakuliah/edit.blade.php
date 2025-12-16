@extends('layouts.dashboard')

@section('title', 'Edit Mata Kuliah')

@section('content')

<div class="card">
    <h2>Edit Mata Kuliah</h2>

    <form action="{{ route('matakuliah.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Kode:</label>
        <input type="text" name="kode" class="form-control" value="{{ $data->kode }}" required>

        <label>Nama Mata Kuliah:</label>
        <input type="text" name="nama_matakuliah" class="form-control" value="{{ $data->nama_matakuliah }}" required>

        <label>SKS:</label>
        <input type="number" name="sks" class="form-control" value="{{ $data->sks }}" required>

        <button type="submit" style="margin-top:10px; padding:10px 15px; background:#09b3e2; 
               border:none; border-radius:8px; color:white; font-weight:600;">
            Update
        </button>
    </form>
</div>

@endsection