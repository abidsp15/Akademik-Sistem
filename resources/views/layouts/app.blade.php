<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Akademik</title>

    <!-- Google Fonts - Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Premium Styles -->
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #38bdf8 !important;
        }
        .nav-link {
            font-weight: 500;
            color: #cbd5e1 !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #f8fafc !important;
            transform: translateY(-1px);
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            background: #ffffff;
            padding: 10px;
        }
        .dropdown-item {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            color: #475569;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.04);
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.2s;
        }
        .btn-sm {
            padding: 5px 10px !important;
            font-size: 0.8rem !important;
            border-radius: 8px !important;
            font-weight: 500 !important;
        }
        /* Custom Premium Table Action Buttons */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            padding: 6px 12px !important;
            border-radius: 8px !important;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-action-detail {
            background-color: rgba(14, 165, 233, 0.1);
            color: #0284c7;
        }
        .btn-action-detail:hover {
            background-color: #0284c7;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
        }
        .btn-action-edit {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }
        .btn-action-edit:hover {
            background-color: #d97706;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.2);
        }
        .btn-action-delete {
            background-color: rgba(225, 29, 72, 0.1);
            color: #e11d48;
        }
        .btn-action-delete:hover {
            background-color: #e11d48;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(225, 29, 72, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.3);
            transform: translateY(-1px);
        }
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        .table th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 14px;
        }
        .table td {
            padding: 14px;
            vertical-align: middle;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>

    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <span class="fs-4">🎓 AkademikSystem</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('siswa*') ? 'active text-white' : '' }}" href="/siswa">Siswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('matpel*') ? 'active text-white' : '' }}" href="/matpel">Mata Pelajaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('ujian*') ? 'active text-white' : '' }}" href="/ujian">Ujian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('peserta*') ? 'active text-white' : '' }}" href="/peserta">Peserta Ujian</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="nav-item dropdown">
                        <a class="btn btn-outline-info dropdown-toggle text-white d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            📊 Menu Laporan
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="/laporan/ujian-tanggal">📅 Ujian berdasarkan Tanggal</a></li>
                            <li><a class="dropdown-item" href="/laporan/jumlah-peserta">👥 Jumlah Peserta Ujian</a></li>
                            <li><a class="dropdown-item" href="/laporan/lulus">🏆 Siswa Lulus Semua Ujian</a></li>
                            <li><a class="dropdown-item" href="/laporan/tidak-lulus">⚠️ Siswa Tidak Lulus / Gagal</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <div class="container py-5 flex-grow-1">
        @yield('content')
    </div>

    <!-- Simple Modern Footer -->
    <footer class="bg-white border-top py-4 text-center mt-auto">
        <div class="container text-muted">
            <small>&copy; 2026 Sistem Informasi Akademik. All Rights Reserved.</small>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Premium Custom JavaScript for Alerts & Deletions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Success Toast Notification
            @if(session('success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            // 2. Global Delete Confirmation Dialog
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const textMessage = this.getAttribute('data-confirm-text') || 'Data ini akan dihapus secara permanen dari sistem!';
                    
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: textMessage,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48', // rose-600
                        cancelButtonColor: '#64748b',  // slate-500
                        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'rounded-4 shadow-lg border-0',
                            title: 'fw-bold text-dark fs-4 pt-3',
                            htmlContainer: 'text-muted fs-6',
                            confirmButton: 'btn btn-danger px-4 py-2 fw-semibold rounded-3 m-1',
                            cancelButton: 'btn btn-secondary px-4 py-2 fw-semibold rounded-3 m-1'
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>