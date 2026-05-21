@extends('layouts.app')

@section('content')

<!-- Statistics Dashboard Summary -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-primary text-white h-100 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 fw-bold mb-1 uppercase tracking-wider fs-8">TOTAL SISWA</h6>
                <h2 class="display-6 fw-extrabold mb-0">{{ $totalSiswa }}</h2>
            </div>
            <div class="fs-1 opacity-50">👨‍🎓</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-success text-white h-100 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 fw-bold mb-1 uppercase tracking-wider fs-8">MATA PELAJARAN</h6>
                <h2 class="display-6 fw-extrabold mb-0">{{ $totalMatpel }}</h2>
            </div>
            <div class="fs-1 opacity-50">📖</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-info text-white h-100 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 fw-bold mb-1 uppercase tracking-wider fs-8">JADWAL UJIAN</h6>
                <h2 class="display-6 fw-extrabold mb-0">{{ $totalUjian }}</h2>
            </div>
            <div class="fs-1 opacity-50">📅</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 border-0 shadow-sm bg-warning text-white h-100 d-flex flex-row align-items-center justify-content-between">
            <div>
                <h6 class="text-white-50 fw-bold mb-1 uppercase tracking-wider fs-8">PESERTA UJIAN</h6>
                <h2 class="display-6 fw-extrabold mb-0">{{ $totalPeserta }}</h2>
            </div>
            <div class="fs-1 opacity-50">✍️</div>
        </div>
    </div>
</div>

<!-- Main Siswa Management Card -->
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Data Siswa</h3>
            <p class="text-muted mb-0">Kelola informasi profil dan detail akademik siswa</p>
        </div>
        <a href="/siswa/create" class="btn btn-primary">
            ➕ Tambah Siswa Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="150">NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat Rumah</th>
                    <th width="280" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $d->nis }}</td>
                        <td class="fw-bold text-dark fs-6">{{ $d->nama }}</td>
                        <td class="text-muted fw-medium">{{ $d->alamat }}</td>
                        <td class="text-center" style="width: 1%; white-space: nowrap;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="/siswa/{{ $d->nis }}" class="btn-action btn-action-detail">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="/siswa/{{ $d->nis }}/edit" class="btn-action btn-action-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="/siswa/{{ $d->nis }}" method="POST" style="display:inline" class="m-0 delete-form" data-confirm-text="Apakah Anda yakin ingin menghapus data siswa: {{ $d->nama }} (NIS: {{ $d->nis }})?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-action-delete">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Belum ada data siswa terdaftar.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection