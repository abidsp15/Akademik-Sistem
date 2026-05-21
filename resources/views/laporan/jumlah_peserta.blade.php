@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="mb-4">
        <h3 class="mb-1 fw-bold"><i class="bi bi-people text-primary me-2"></i> Jumlah Peserta Ujian</h3>
        <p class="text-muted mb-0">Menampilkan daftar ujian, mata pelajaran, tanggal pelaksanaan, serta jumlah siswa yang mengikutinya</p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="80" class="text-center">ID</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th class="text-center" width="180">Jumlah Peserta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $d->id_ujian }}</td>
                        <td class="fw-bold text-dark">{{ $d->nama_ujian }}</td>
                        <td>
                            <span class="badge bg-light text-dark border py-2 px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-book"></i> {{ $d->matpel->nama_matpel ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-muted fw-medium">
                            <i class="bi bi-calendar3 text-primary me-1"></i> {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y H:i') }}
                        </td>
                        <td class="text-center">
                            @if($d->peserta_count > 0)
                                <span class="badge bg-primary py-2 px-3 fs-7 d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-person-fill"></i> {{ $d->peserta_count }} Siswa
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle py-2 px-3 fs-7 d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-person"></i> 0 Siswa
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Belum ada data ujian atau peserta.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
