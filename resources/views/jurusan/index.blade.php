@extends('layouts.dashboard')

@section('title', 'Data Jurusan')

@section('content')
<div class="card">
    <h2 style="margin-bottom: 20px;">Data Jurusan</h2>

    <!-- Tombol Tambah -->
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary">+ Tambah Jurusan</a>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Jurusan</th>
                <th>Jenjang Pendidikan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jurusan as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->nama_jurusan }}</td>
                <td>{{ $item->jenjang_pendidikan }}</td>
                <td>
                    <a href="{{ route('jurusan.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('jurusan.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Hapus jurusan ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection