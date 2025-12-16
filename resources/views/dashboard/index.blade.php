@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-gray-700">User</h3>
        <p class="text-3xl font-bold text-purple-600">
            {{ session('user_name') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-gray-700">Role</h3>
        <p class="text-3xl font-bold text-blue-600">
            {{ ucfirst(session('user_role')) }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-gray-700">Status</h3>
        <p class="text-3xl font-bold text-green-600">
            Aktif
        </p>
    </div>

</div>
@endsection
