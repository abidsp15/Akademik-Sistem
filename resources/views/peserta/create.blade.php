@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h3 class="mb-3 fw-bold text-center">Daftar & Input Nilai Peserta</h3>
            <hr class="mb-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/peserta" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nis" class="form-label fw-semibold">Pilih Siswa</label>
                    <select class="form-select @error('nis') is-invalid @enderror" 
                            id="nis" 
                            name="nis" 
                            required>
                        <option value="" disabled selected>-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->nis }}" {{ old('nis') == $s->nis ? 'selected' : '' }}>
                                {{ $s->nama }} (NIS: {{ $s->nis }})
                            </option>
                        @endforeach
                    </select>
                    @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="id_ujian" class="form-label fw-semibold">Pilih Jadwal Ujian</label>
                    <select class="form-select @error('id_ujian') is-invalid @enderror" 
                            id="id_ujian" 
                            name="id_ujian" 
                            required>
                        <option value="" disabled selected>-- Pilih Ujian --</option>
                        @foreach($ujian as $u)
                            <option value="{{ $u->id_ujian }}" {{ old('id_ujian') == $u->id_ujian ? 'selected' : '' }}>
                                {{ $u->nama_ujian }} - (Mapel: {{ $u->matpel->nama_matpel ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_ujian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="nilai" class="form-label fw-semibold">Nilai Ujian (0 - 100)</label>
                    <input type="number" 
                           class="form-control @error('nilai') is-invalid @enderror" 
                           id="nilai" 
                           name="nilai" 
                           placeholder="Masukkan nilai ujian siswa"
                           min="0"
                           max="100"
                           value="{{ old('nilai') }}"
                           required>
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> Catatan: Nilai &ge; 75 otomatis lulus, di bawah 75 tidak lulus.
                    </div>
                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/peserta" class="btn btn-light border d-inline-flex align-items-center gap-1">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
                        <i class="bi bi-floppy"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
