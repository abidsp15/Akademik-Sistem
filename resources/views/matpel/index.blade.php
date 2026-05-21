@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold">Data Mata Pelajaran</h3>
            <p class="text-muted mb-0">Kelola daftar mata pelajaran dalam sistem akademik</p>
        </div>
        <a href="/matpel/create" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tambah Mata Pelajaran
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="80" class="text-center">ID</th>
                    <th>Nama Mata Pelajaran</th>
                    <th width="220" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $d->id_matpel }}</td>
                        <td class="fw-semibold">{{ $d->nama_matpel }}</td>
                        <td class="text-center" style="width: 1%; white-space: nowrap;">
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <a href="/matpel/{{ $d->id_matpel }}/edit" class="btn-action btn-action-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="/matpel/{{ $d->id_matpel }}" method="POST" style="display:inline" class="m-0 delete-form" data-confirm-text="Apakah Anda yakin ingin menghapus mata pelajaran: {{ $d->nama_matpel }} (ID: {{ $d->id_matpel }})?">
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
                        <td colspan="3" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Belum ada data mata pelajaran.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
