@extends('layouts.dashboard')

@section('title', 'Data Mata Kuliah')

@section('content')

<div class="card">
    <h2 style="margin-bottom: 20px;">Data MataKuliah</h2>

    <!-- Tombol Tambah -->
    <a href="{{ route('matakuliah.create') }}"
       style="padding:10px 15px; background: #15d4fa; color:white; border-radius:8px; 
              text-decoration:none; font-weight:600;">
        + Tambah MataKuliah
    </a>
    <br><br>

    <table style="width: 100%; border-collapse: collapse; text-align:center;">
        <thead>
            <tr style="background:#545252aa; height:60px;">
                <th style="padding:12px;">Kode</th>
                <th style="padding:12px;">Nama MataKuliah</th>
                <th style="padding:12px;">SKS</th>
                <th style="padding:12px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $mk)
            <tr style="height:70px;">

                <!-- Kode -->
                <td style="padding:12px; border-bottom:1px solid #999;">
                    {{ $mk->kode }}
                </td>

                <!-- Nama MK -->
                <td style="padding:12px; border-bottom:1px solid #999;">
                    {{ $mk->nama_matakuliah }}
                </td>

                <!-- SKS -->
                <td style="padding:12px; border-bottom:1px solid #999;">
                    {{ $mk->sks }}
                </td>

                <!-- Aksi -->
                <td style="padding:12px; border-bottom:1px solid #999;">

                    <a href="{{ route('matakuliah.edit', $mk->id) }}"
                        style="padding:6px 12px; background:#09b3e2; color:white; 
                               font-weight:600; border-radius:8px; text-decoration:none; margin-right:6px;">
                        Edit
                    </a>

                    <form action="{{ route('matakuliah.destroy', $mk->id) }}"
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')"
                            style="padding:6px 12px; background:#b80505; color:white; border:none; 
                                   border-radius:8px; cursor:pointer; font-weight:600;">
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