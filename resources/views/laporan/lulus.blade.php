@extends('layouts.app')

@section('content')

<div class="row">
    <!-- Summary Card -->
    <div class="col-md-4 mb-4">
        <div class="card p-4 text-center bg-white shadow-sm border-0 h-100 d-flex flex-column justify-content-center align-items-center">
            <i class="bi bi-trophy text-warning display-4 mb-2"></i>
            <h5 class="text-muted fw-bold mb-1">Lulus Semua Ujian</h5>
            <h1 class="display-3 fw-bold text-success mb-2">{{ $total }}</h1>
            <p class="text-secondary small mb-0 px-3">
                Jumlah siswa unik yang telah berpartisipasi dalam ujian dan **lulus di seluruh ujian** yang mereka ikuti.
            </p>
        </div>
    </div>

    <!-- Student List Card -->
    <div class="col-md-8 mb-4">
        <div class="card p-4 shadow-sm border-0 h-100">
            <h4 class="fw-bold mb-3">Daftar Siswa Berprestasi</h4>
            <p class="text-muted mb-4">Siswa-siswa di bawah ini telah menyelesaikan semua ujian terdaftar dengan status **LULUS**</p>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $siswa)
                            <tr>
                                <td class="fw-bold text-secondary">{{ $siswa->nis }}</td>
                                <td class="fw-semibold">{{ $siswa->nama }}</td>
                                <td class="text-muted">{{ $siswa->alamat }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <p class="fs-5 mb-0">Belum ada siswa yang lulus di seluruh ujian.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
