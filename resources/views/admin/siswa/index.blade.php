@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-users"></i> Kelola Data Siswa</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Halaman ini adalah placeholder untuk fitur Data Siswa. 
            Jika diperlukan, fitur master siswa dapat ditambahkan di sini.
        </div>
        <p>Untuk saat ini, belum ada modul master siswa yang terpasang dalam sistem.</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
