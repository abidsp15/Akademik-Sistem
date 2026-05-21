@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Peserta Ujian</h3>
            <p class="text-muted mb-0">Kelola pendaftaran siswa pada ujian dan nilai kelulusan</p>
        </div>
        <a href="/peserta/create" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-person-plus"></i> Daftar & Input Nilai Peserta
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="80" class="text-center">ID</th>
                    <th>Siswa (NIS)</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th class="text-center">Nilai</th>
                    <th class="text-center">Status Kelulusan</th>
                    <th width="220" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $d->id }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $d->siswa->nama ?? 'N/A' }}</div>
                            <small class="text-muted">NIS: {{ $d->nis }}</small>
                        </td>
                        <td class="fw-medium text-secondary">{{ $d->ujian->nama_ujian ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-light text-dark border py-2 px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-book"></i> {{ $d->ujian->matpel->nama_matpel ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-center fw-bold fs-5 text-dark">{{ $d->nilai }}</td>
                        <td class="text-center">
                            @if($d->status == 'LULUS')
                                <span class="badge bg-success-subtle text-success py-2 px-3 border border-success-subtle fs-7 d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-check-circle-fill"></i> LULUS
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger py-2 px-3 border border-danger-subtle fs-7 d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-exclamation-triangle-fill"></i> TIDAK LULUS
                                </span>
                            @endif
                        </td>
                        <td class="text-center" style="width: 1%; white-space: nowrap;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="/peserta/{{ $d->id }}/edit" class="btn-action btn-action-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="/peserta/{{ $d->id }}" method="POST" style="display:inline" class="m-0 delete-form" data-confirm-text="Apakah Anda yakin ingin menghapus peserta ujian: {{ $d->siswa->nama ?? 'N/A' }} dari jadwal {{ $d->ujian->nama_ujian ?? 'N/A' }}?">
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
                        <td colspan="7" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Belum ada data peserta ujian.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
