@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 shadow-sm">
            <h3 class="mb-3 fw-bold text-center">Tambah Mata Pelajaran</h3>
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

            <form action="/matpel" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="nama_matpel" class="form-label fw-semibold">Nama Mata Pelajaran</label>
                    <input type="text" 
                           class="form-control @error('nama_matpel') is-invalid @enderror" 
                           id="nama_matpel" 
                           name="nama_matpel" 
                           placeholder="Masukkan nama mata pelajaran (contoh: Matematika)"
                           value="{{ old('nama_matpel') }}"
                           required>
                    @error('nama_matpel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/matpel" class="btn btn-light border d-inline-flex align-items-center gap-1">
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
