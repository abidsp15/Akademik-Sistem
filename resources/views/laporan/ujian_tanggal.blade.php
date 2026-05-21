@extends('layouts.app')

@section('content')

<div class="card p-4 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h3 class="mb-1 fw-bold"><i class="bi bi-calendar-event text-primary me-2"></i> Ujian berdasarkan Tanggal</h3>
            <p class="text-muted mb-0">Menampilkan jadwal ujian pada tanggal tertentu</p>
        </div>
        
        <!-- Premium Filter Form -->
        <form action="/laporan/ujian-tanggal" method="GET" class="mt-3 mt-md-0 d-flex gap-2 align-items-center">
            <label for="tanggal" class="fw-semibold text-secondary mb-0 text-nowrap">Filter Tanggal:</label>
            <input type="date" 
                   name="tanggal" 
                   id="tanggal" 
                   class="form-control" 
                   value="{{ $tanggal }}" 
                   onchange="this.form.submit()">
            <button type="submit" class="btn btn-primary d-md-none">Cari</button>
        </form>
    </div>

    <div class="alert alert-info py-3 border-0 d-flex align-items-center" role="alert">
        <i class="bi bi-search me-2 fs-5 text-info"></i>
        <div>
            Menampilkan data ujian untuk tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="80" class="text-center">ID</th>
                    <th>Nama Ujian</th>
                    <th>Mata Pelajaran</th>
                    <th>Waktu Pelaksanaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $d->id_ujian }}</td>
                        <td class="fw-semibold text-dark">{{ $d->nama_ujian }}</td>
                        <td>
                            <span class="badge bg-secondary py-2 px-3 d-inline-flex align-items-center gap-1">
                                <i class="bi bi-book"></i> {{ $d->matpel->nama_matpel ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-muted fw-semibold">
                            <i class="bi bi-clock text-primary me-1"></i> {{ \Carbon\Carbon::parse($d->tanggal)->format('H:i') }} WIB
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <p class="fs-5 mb-0">Tidak ada jadwal ujian pada tanggal ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
