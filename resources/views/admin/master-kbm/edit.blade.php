@extends('layouts.app')

@section('title', 'Edit Data Master KBM')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-edit"></i> Edit Data Master KBM
        </h5>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.master-kbm.update', $masterKbm) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                <input
                    type="text"
                    name="mata_pelajaran"
                    id="mata_pelajaran"
                    class="form-control"
                    value="{{ old('mata_pelajaran', $masterKbm->mata_pelajaran) }}"
                    required
                >

                @error('mata_pelajaran')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="capaian_pembelajaran" class="form-label">Capaian Pembelajaran</label>
                <textarea
                    name="capaian_pembelajaran"
                    id="capaian_pembelajaran"
                    class="form-control"
                    rows="6"
                    required
                >{{ old('capaian_pembelajaran', $masterKbm->capaian_pembelajaran) }}</textarea>

                @error('capaian_pembelajaran')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui
                </button>

                <a href="{{ route('admin.master-kbm.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>


@endsection


