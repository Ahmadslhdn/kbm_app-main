@extends('layouts.app')

@section('title', 'Input Agenda KBM')

@section('content')
<div class="card">
<div class="card-header">
<h5 class="mb-0"><i class="fas fa-book"></i> Input Agenda KBM (UC8)</h5>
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
            $agendaExisting = \App\Models\AgendaKbm::where('absensi_id', $absensi->id)->first();
        @endphp

        <form method="POST" action="{{ route('agenda.store') }}">
            @csrf
            <input type="hidden" name="absensi_id" value="{{ $absensi->id }}" />

            <div class="mb-3">
                <label class="form-label">Master KBM / Capaian Pembelajaran <span class="text-danger">*</span></label>
                <select name="master_kbm_id" class="form-control @error('master_kbm_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Master KBM --</option>
                    @foreach($masterKbms as $mk)
                        <option value="{{ $mk->id }}"
                            @if(old('master_kbm_id', $agendaExisting->master_kbm_id ?? null) == $mk->id) selected @endif>
                            {{ $mk->capaian_pembelajaran }}
                        </option>
                    @endforeach
                </select>
                @error('master_kbm_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">UC8 - Materi <span class="text-danger">*</span></label>
                <input type="text" name="materi" class="form-control @error('materi') is-invalid @enderror" required
                    value="{{ old('materi', $agendaExisting->materi ?? '') }}" />
                @error('materi')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">UC8 - Catatan <span class="text-muted">(opsional)</span></label>
                <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3">{{ old('catatan', $agendaExisting->catatan ?? '') }}</textarea>
                @error('catatan')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>





            <div class="d-grid gap-2 mt-4">

                <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-save"></i> Simpan Agenda
                </button>
                <a href="{{ route('agenda.index') }}" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

