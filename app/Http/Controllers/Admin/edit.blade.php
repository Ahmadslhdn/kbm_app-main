@extends('layouts.app')
@section('title', 'Edit Master KBM')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Master KBM</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.master-kbm.update', $masterKbm->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control @error('mata_pelajaran') is-invalid @enderror" value="{{ old('mata_pelajaran', $masterKbm->mata_pelajaran) }}" required>
                @error('mata_pelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Capaian Pembelajaran (Target Materi / Prota & Prosem)</label>
                <textarea name="capaian_pembelajaran" rows="5" class="form-control @error('capaian_pembelajaran') is-invalid @enderror" required>{{ old('capaian_pembelajaran', $masterKbm->capaian_pembelajaran) }}</textarea>
                @error('capaian_pembelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Data</button>
                <a href="{{ route('admin.master-kbm.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection