@extends('layouts.app')

@section('title', 'Edit Jadwal Pelajaran')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Jadwal Pelajaran</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="/admin/jadwal/{{ $jadwal->id }}">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Guru <span class="text-danger">*</span></label>
                <select name="guru_id" class="form-control @error('guru_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}" @selected($jadwal->guru_id == $guru->id)>
                        {{ $guru->nama }} - {{ $guru->mata_pelajaran }}
                    </option>
                    @endforeach
                </select>
                @error('guru_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                <select name="kelas_id" class="form-control @error('kelas_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $kelas)
                    <option value="{{ $kelas->id }}" @selected($jadwal->kelas_id == $kelas->id)>
                        {{ $kelas->nama_kelas }} ({{ $kelas->barcode }})
                    </option>
                    @endforeach
                </select>
                @error('kelas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                <input type="text" name="mata_pelajaran" class="form-control @error('mata_pelajaran') is-invalid @enderror" 
                    value="{{ $jadwal->mata_pelajaran }}" required>
                @error('mata_pelajaran') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Hari <span class="text-danger">*</span></label>
                <select name="hari" class="form-control @error('hari') is-invalid @enderror" required>
                    <option value="Senin" @selected($jadwal->hari == 'Senin')>Senin</option>
                    <option value="Selasa" @selected($jadwal->hari == 'Selasa')>Selasa</option>
                    <option value="Rabu" @selected($jadwal->hari == 'Rabu')>Rabu</option>
                    <option value="Kamis" @selected($jadwal->hari == 'Kamis')>Kamis</option>
                    <option value="Jumat" @selected($jadwal->hari == 'Jumat')>Jumat</option>
                    <option value="Sabtu" @selected($jadwal->hari == 'Sabtu')>Sabtu</option>
                </select>
                @error('hari') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                    <input type="time" name="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror" 
                        value="{{ $jadwal->jam_mulai->format('H:i') }}" required>
                    @error('jam_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                    <input type="time" name="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror" 
                        value="{{ $jadwal->jam_selesai->format('H:i') }}" required>
                    @error('jam_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui
                </button>
                <a href="/admin/jadwal" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
