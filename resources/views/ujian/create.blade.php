@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h3 class="mb-3 fw-bold text-center">Tambah Jadwal Ujian</h3>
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

            <form action="/ujian" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama_ujian" class="form-label fw-semibold">Nama Ujian</label>
                    <input type="text" 
                           class="form-control @error('nama_ujian') is-invalid @enderror" 
                           id="nama_ujian" 
                           name="nama_ujian" 
                           placeholder="Masukkan nama ujian (contoh: Ujian Akhir Semester)"
                           value="{{ old('nama_ujian') }}"
                           required>
                    @error('nama_ujian')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="id_matpel" class="form-label fw-semibold">Mata Pelajaran</label>
                    <select class="form-select @error('id_matpel') is-invalid @enderror" 
                            id="id_matpel" 
                            name="id_matpel" 
                            required>
                        <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                        @foreach($matpel as $m)
                            <option value="{{ $m->id_matpel }}" {{ old('id_matpel') == $m->id_matpel ? 'selected' : '' }}>
                                {{ $m->nama_matpel }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_matpel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal & Waktu Ujian</label>
                    <input type="datetime-local" 
                           class="form-control @error('tanggal') is-invalid @enderror" 
                           id="tanggal" 
                           name="tanggal" 
                           value="{{ old('tanggal') }}"
                           required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/ujian" class="btn btn-light border d-inline-flex align-items-center gap-1">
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
