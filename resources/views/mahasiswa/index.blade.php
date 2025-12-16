@extends('layouts.dashboard')

@section('title', 'Data Mahasiswa')

@section('content')

<style>
    .header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .title-page {
        font-size: 28px;
        font-weight: 700;
        color: #e21313ff;
    }

    .btn-add {
        padding: 10px 18px;
        background: #007bff;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        transition: .2s;
    }
    .btn-add:hover {
        background: #0066d4;
        transform: translateY(-2px);
    }

    .table-container {
        background: #ffffff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    thead tr {
        background: #f2f4f7;
        border-bottom: 2px solid #d6d6d6;
    }

    thead th {
        padding: 14px;
        font-weight: bold;
        color: #333;
        text-transform: uppercase;
        font-size: 12px;
        text-align: left;
    }

    tbody tr:hover {
        background: #f8fbff;
    }

    tbody td {
        padding: 14px;
        border-bottom: 1px solid #eee;
        color: #333;
        vertical-align: middle;
    }

    .foto-mhs {
        width: 55px;
        height: 55px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 2px 4px rgba(0,0,0,0.18);
    }

    .mk-badge {
        background: #e7f4ff;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        display: inline-block;
        margin-bottom: 4px;
        font-weight: 600;
        color: #0c5a88;
        border: 1px solid #c7e7ff;
    }

    .btn-edit {
        padding: 8px 12px;
        background: #ffc107;
        color: #333;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-edit:hover {
        background: #e0a800;
    }

    .btn-delete {
        padding: 8px 12px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-delete:hover {
        background: #c82333;
    }

</style>

<div class="header-flex">
    <div class="title-page">Data Mahasiswa</div>

    <a href="{{ route('mahasiswa.create') }}" class="btn-add">
        + Tambah Mahasiswa
    </a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>MataKuliah</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            {{-- FIX: gunakan $mahasiswas, BUKAN $mahasiswa --}}
            @foreach ($mahasiswas as $m)
            <tr>

                <td>
                    @if ($m->foto)
                        <img src="{{ asset('uploads/mahasiswa/' . $m->foto) }}" class="foto-mhs">
                    @else
                        <span style="color:#777;">-</span>
                    @endif
                </td>

                <td>{{ $m->nim }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>

                <td>
                    @if ($m->mataKuliah && $m->mataKuliah->count() > 0)
                        @foreach ($m->mataKuliah as $mk)
                            <span class="mk-badge">
                                {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                            </span><br>
                        @endforeach
                    @else
                        <span style="color:#999;">Belum ada</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn-edit">Edit</a>

                    <form action="{{ route('mahasiswa.destroy', $m->id) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                class="btn-delete">
                            Hapus
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach

        </tbody>
    </table>
</div>

@endsection