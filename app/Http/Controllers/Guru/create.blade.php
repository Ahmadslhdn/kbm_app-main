@extends('layouts.app')
@section('title', 'Input Agenda KBM & Rekap Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Input Agenda KBM & Rekap Siswa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('guru.agenda.store') }}" method="POST">
            @csrf
            <input type="hidden" name="absensi_id" value="{{ $absensi->id }}">
            
            <h6 class="text-primary mt-2">1. Agenda KBM (UC8)</h6>
            <div class="mb-3">
                <label class="form-label">Capaian Pembelajaran (Master KBM)</label>
                <select name="master_kbm_id" class="form-select" required>
                    <option value="">-- Pilih Capaian Pembelajaran --</option>
                    @foreach($masterKbms as $kbm)
                        <option value="{{ $kbm->id }}">{{ $kbm->mata_pelajaran }} - {{ Str::limit($kbm->capaian_pembelajaran, 50) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Materi yang Diajarkan</label>
                <input type="text" name="materi" class="form-control" required placeholder="Contoh: Bilangan Bulat">
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan Aktivitas Kelas</label>
                <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Siswa aktif bertanya..."></textarea>
            </div>

            <hr>
            <h6 class="text-primary mt-2">2. Rekap Presensi Siswa (UC9)</h6>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Hadir</label>
                    <input type="number" name="jml_hadir" class="form-control" value="0" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Sakit</label>
                    <input type="number" name="jml_sakit" class="form-control" value="0" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Izin</label>
                    <input type="number" name="jml_izin" class="form-control" value="0" min="0" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Alfa</label>
                    <input type="number" name="jml_alfa" class="form-control" value="0" min="0" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Agenda
                </button>
                <a href="{{ route('guru.absensi.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection