@extends('layouts.app')

@section('title', 'Input Rekap Absensi Siswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-users"></i> Input Rekap Absensi Siswa (UC9)</h5>
    </div>

    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="small text-muted">Tanggal Absensi</div>
                    <div><strong>{{ optional($absensi->tanggal)->format('d-m-Y') }}</strong></div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Mapel</div>
                    <div><strong>{{ $absensi->jadwalPelajaran->mata_pelajaran ?? '-' }}</strong></div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Kelas</div>
                    <div><code>{{ $absensi->kelas->nama_kelas ?? '-' }}</code></div>
                </div>
            </div>
        </div>

        @php
            $agendaExisting = $agendaExisting ?? null;
        @endphp

        <form method="POST" action="{{ route('rekap-siswa.store') }}">
            @csrf
            <input type="hidden" name="absensi_id" value="{{ $absensi->id }}" />

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Jumlah Siswa Hadir <span class="text-danger">*</span></label>
                    <input type="number" min="0" name="jml_hadir" class="form-control @error('jml_hadir') is-invalid @enderror" required
                        value="{{ old('jml_hadir', $agendaExisting->jml_hadir ?? 0) }}" />
                    @error('jml_hadir')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Siswa Sakit <span class="text-danger">*</span></label>
                    <input type="number" min="0" name="jml_sakit" class="form-control @error('jml_sakit') is-invalid @enderror" required
                        value="{{ old('jml_sakit', $agendaExisting->jml_sakit ?? 0) }}" />
                    @error('jml_sakit')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Siswa Izin <span class="text-danger">*</span></label>
                    <input type="number" min="0" name="jml_izin" class="form-control @error('jml_izin') is-invalid @enderror" required
                        value="{{ old('jml_izin', $agendaExisting->jml_izin ?? 0) }}" />
                    @error('jml_izin')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Siswa Alfa <span class="text-danger">*</span></label>
                    <input type="number" min="0" name="jml_alfa" class="form-control @error('jml_alfa') is-invalid @enderror" required
                        value="{{ old('jml_alfa', $agendaExisting->jml_alfa ?? 0) }}" />
                    @error('jml_alfa')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="form-label">Catatan Tambahan / Keterangan (Opsional)</label>
                <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3">{{ old('catatan', $agendaExisting->catatan ?? '') }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-save"></i> Simpan Rekap Absensi Siswa
                </button>
                <a href="{{ route('rekap-siswa.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection

