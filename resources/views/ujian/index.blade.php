@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Data Ujian</h3>
            <p class="text-muted mb-0">Kelola jadwal dan data ujian yang terdaftar</p>
        </div>
        <a href="/ujian/create" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar-plus"></i> Tambah Jadwal Ujian
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="80" class="text-center">ID</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th>Tanggal & Waktu Ujian</th>
                    <th width="220" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $d->id_ujian }}</td>
                        <td class="fw-semibold text-dark">{{ $d->nama_ujian }}</td>
                        <td>
                            <span class="badge bg-secondary py-2 px-3 fs-7 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-book"></i> {{ $d->matpel->nama_matpel ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-muted fw-medium">
                            <i class="bi bi-calendar3 me-1 text-primary"></i> {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y H:i') }}
                        </td>
                        <td class="text-center" style="width: 1%; white-space: nowrap;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="/ujian/{{ $d->id_ujian }}/edit" class="btn-action btn-action-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="/ujian/{{ $d->id_ujian }}" method="POST" style="display:inline" class="m-0 delete-form" data-confirm-text="Apakah Anda yakin ingin menghapus jadwal ujian: {{ $d->nama_ujian }} (ID: {{ $d->id_ujian }})?">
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
                        <td colspan="5" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Belum ada data jadwal ujian.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
