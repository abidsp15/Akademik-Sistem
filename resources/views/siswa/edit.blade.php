@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h3 class="mb-3 fw-bold text-center">Edit Data Siswa</h3>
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

            <form action="/siswa/{{ $data->nis }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="nis" class="form-label fw-semibold">Nomor Induk Siswa (NIS)</label>
                    <input type="text" 
                           class="form-control" 
                           id="nis" 
                           value="{{ $data->nis }}" 
                           disabled>
                    <div class="form-text text-muted">NIS tidak dapat diubah setelah disimpan.</div>
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" 
                           class="form-control @error('nama') is-invalid @enderror" 
                           id="nama" 
                           name="nama" 
                           value="{{ old('nama', $data->nama) }}"
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label fw-semibold">Alamat Tempat Tinggal</label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" 
                              name="alamat" 
                              rows="3" 
                              required>{{ old('alamat', $data->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/siswa" class="btn btn-light border d-inline-flex align-items-center gap-1">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
                        <i class="bi bi-floppy"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection