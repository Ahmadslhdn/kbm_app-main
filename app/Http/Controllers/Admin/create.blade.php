@extends('layouts.app')
@section('title', 'Tambah Master KBM')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Tambah Master KBM</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.master-kbm.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control @error('mata_pelajaran') is-invalid @enderror" value="{{ old('mata_pelajaran') }}" required placeholder="Contoh: Matematika">
                @error('mata_pelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Capaian Pembelajaran (Target Materi / Prota & Prosem)</label>
                <textarea name="capaian_pembelajaran" rows="5" class="form-control @error('capaian_pembelajaran') is-invalid @enderror" required placeholder="Tuliskan detail capaian pembelajaran di sini...">{{ old('capaian_pembelajaran') }}</textarea>
                @error('capaian_pembelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('admin.master-kbm.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection