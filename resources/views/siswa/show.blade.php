@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0 fw-bold">Detail Profil Siswa</h3>
                <span class="badge bg-primary py-2 px-3 fs-7">Profil Aktif</span>
            </div>
            <hr class="mb-4">

            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th width="240" class="bg-light fw-bold text-secondary">Nomor Induk Siswa (NIS)</th>
                            <td class="fw-bold text-dark fs-5">{{ $data->nis }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light fw-bold text-secondary">Nama Lengkap</th>
                            <td class="fw-semibold text-dark">{{ $data->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light fw-bold text-secondary">Alamat Lengkap</th>
                            <td class="text-muted fw-medium">{{ $data->alamat }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <a href="/siswa" class="btn btn-light border d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <a href="/siswa/{{ $data->nis }}/edit" class="btn btn-warning d-inline-flex align-items-center gap-1 text-dark">
                    <i class="bi bi-pencil"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>
</div>

@endsection