@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="mb-4">
        <h3 class="mb-1 fw-bold"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Siswa Tidak Lulus / Gagal</h3>
        <p class="text-muted mb-0">Menampilkan daftar siswa yang dinyatakan tidak lulus beserta mata pelajaran terkait</p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th class="text-center" width="120">Nilai</th>
                    <th class="text-center" width="180">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="fw-bold text-muted">{{ $d->nis }}</td>
                        <td class="fw-semibold text-dark">{{ $d->siswa->nama ?? 'N/A' }}</td>
                        <td class="text-secondary fw-medium">{{ $d->ujian->nama_ujian ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border py-2 px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-book"></i> {{ $d->ujian->matpel->nama_matpel ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-danger fs-5">{{ $d->nilai }}</td>
                        <td class="text-center">
                            <span class="badge bg-danger-subtle text-danger py-2 px-3 border border-danger-subtle fs-7 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-circle-fill"></i> TIDAK LULUS
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Luar biasa! Tidak ada siswa yang gagal/tidak lulus ujian saat ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
