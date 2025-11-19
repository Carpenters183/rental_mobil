<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Saya - SEWAQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/phosphor-icons@1.4.2/src/css/icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            background: #f8fafc;
            font-family: "Inter", sans-serif;
            padding-top: 100px;
            margin: 0;
        }

        /* Header Styles - TETAP SAMA */
        .header {
            background: rgba(19, 25, 33, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navmenu ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: -0.1rem;
        }

        .cta-btn {
            background: transparent;
            color: #0F1111;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: normal;
            transition: all 0.3s;
            border: none;
            font-size: 0.9rem;
        }

        .cta-btn:hover {
            background: #F7CA00;
            transform: translateY(-1px);
        }

        /* PERBAIKAN: Layout Minimalis */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 2rem 0 1rem 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-nav {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .transaction-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .transaction-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-color: #cbd5e1;
        }

        .status-badge {
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .filter-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.875rem;
        }

        .filter-btn.active {
            background: #1e293b;
            color: white;
        }

        .filter-btn:hover:not(.active) {
            background: #e2e8f0;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 8px;
        }

        .info-item {
            background: white;
            padding: 0.75rem;
            border-radius: 6px;
            border-left: 3px solid #3b82f6;
        }

        .info-label {
            font-size: 0.75rem;
            color: #6b7280;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 0.875rem;
            color: #1f2937;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .empty-state-icon {
            width: 64px;
            height: 64px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .empty-state-icon i {
            font-size: 1.5rem;
            color: #6b7280;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            padding: 1.25rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-body {
            padding: 1.25rem;
        }

        .modal-footer {
            padding: 1.25rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 0.75rem;
        }

        .star-rating {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin: 1rem 0;
        }

        .star-rating i {
            font-size: 1.5rem;
            color: #d1d5db;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .star-rating i.active {
            color: #f59e0b;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding-top: 80px;
            }

            .page-header {
                padding: 1.5rem 0 1rem 0;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .action-buttons .action-btn {
                width: 100%;
                justify-content: center;
            }

            .filter-section {
                padding: 1rem;
            }

            .transaction-card {
                padding: 1rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .modal-content {
                margin: 1rem;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.3s ease;
        }
    </style>
</head>

<body class="text-gray-900 bg-gray-50">

    <!-- Header - TETAP SAMA -->
    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <!-- Logo -->
            <a href="" class="flex items-center me-auto">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo SEWAQU" class="h-20 w-auto max-h-none">
            </a>

            <!-- Menu Navigasi -->
            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ url('/#home') }}">Home</a></li>
                    <li><a href="{{ url('/#about') }}">About</a></li>
                    <li><a href="{{ url('/#layanan') }}">Layanan</a></li>
                    <li><a href="{{ url('/#services') }}">Services</a></li>
                    <li><a href="{{ url('/#sewa') }}" class="active">Sewa</a></li>
                    <li><a href="{{ url('/#contact') }}">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <!-- Bagian Login / Profil -->
            <div class="ms-auto">
                @guest
                <!-- Jika belum login -->
                <a href="{{ route('login') }}" class="cta-btn">Masuk</a>
                @else
                <!-- Jika sudah login -->
                <div class="dropdown">
                    <button class="btn p-0 border-0" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="d-flex align-items-center gap-2 bg-dark bg-opacity-25 px-3 py-2 rounded-pill border border-light border-opacity-25 hover-shadow transition-all">
                            @if (Auth::user()->foto)
                            <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                class="rounded-circle border border-2 border-white shadow-sm"
                                style="width: 42px; height: 42px; object-fit: cover;">
                            @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true" alt="Foto Profil"
                                class="rounded-circle border border-2 border-white shadow-sm"
                                style="width: 42px; height: 42px; object-fit: cover;">
                            @endif

                            <div class="d-flex flex-column text-start me-2">
                                <span class="fw-semibold text-white fs-6">{{ Auth::user()->name }}</span>
                                <small class="text-white text-opacity-75 text-capitalize">
                                    <i class="bi bi-person-badge me-1"></i>{{ ucfirst(Auth::user()->role) }}
                                </small>
                            </div>

                            <i class="bi bi-chevron-down text-white text-opacity-75"></i>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2"
                        style="min-width: 220px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);">
                        <!-- Header Profil -->
                        <li class="px-3 py-2 border-bottom">
                            <div class="d-flex align-items-center">
                                @if (Auth::user()->foto)
                                <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                    class="rounded-circle border border-2 border-white shadow-sm"
                                    style="width: 42px; height: 42px; object-fit: cover;">
                                @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true" alt="Foto Profil"
                                    class="rounded-circle border border-2 border-white shadow-sm"
                                    style="width: 42px; height: 42px; object-fit: cover;">
                                @endif
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}</h6>
                                    <small class="text-muted">{{ Auth::user()->email }}</small>
                                </div>
                            </div>
                        </li>

                        <!-- Menu Items -->
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('profile') }}">
                                <div class="dropdown-icon bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 32px; height: 32px;">
                                    <i class="bi bi-gear text-primary fs-6"></i>
                                </div>
                                <div>
                                    <span class="fw-medium">Setting Profil</span>
                                </div>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('transactions.my') }}">
                                <div class="dropdown-icon bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 32px; height: 32px;">
                                    <i class="bi bi-clipboard-check text-success fs-6"></i>
                                </div>
                                <div>
                                    <span class="fw-medium">Pesanan Saya</span>
                                </div>
                            </a>
                        </li>

                        <!-- Untuk Admin/Petugas -->
                        @if(in_array(Auth::user()->role, ['admin', 'petugas']))
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2" href="{{ route('dashboard') }}">
                                <div class="dropdown-icon bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 32px; height: 32px;">
                                    <i class="bi bi-speedometer2 text-warning fs-6"></i>
                                </div>
                                <div>
                                    <span class="fw-medium">Dashboard</span>
                                </div>
                            </a>
                        </li>
                        @endif

                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>

                        <!-- Logout -->
                        <li>
                            <a class="dropdown-item d-flex align-items-center py-2 text-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="dropdown-icon bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 32px; height: 32px;">
                                    <i class="bi bi-box-arrow-right text-danger fs-6"></i>
                                </div>
                                <div>
                                    <span class="fw-medium">Keluar</span>
                                </div>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
                @endguest
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <div class="page-header">
        <div class="main-container px-4">
            <!-- Breadcrumb Navigation -->
            <div class="breadcrumb-nav">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ url('/#sewa') }}"
                            class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali ke Sewa</span>
                        </a>
                        <div class="h-6 w-px bg-gray-300"></div>
                        <nav class="text-sm text-gray-600">
                            <a href="{{ url('/#sewa') }}" class="hover:text-gray-900">Sewa</a>
                            <span class="mx-2">/</span>
                            <span class="text-gray-900 font-medium">Riwayat Transaksi</span>
                        </nav>
                    </div>

                    <div class="action-buttons">
                        <button onclick="openReportModal()"
                            class="action-btn bg-red-500 text-white hover:bg-red-600">
                            <i class="bi bi-flag-fill"></i>
                            Laporkan Masalah
                        </button>

                        <a href="{{ route('reports.history') }}"
                            class="action-btn bg-blue-500 text-white hover:bg-blue-600">
                            <i class="bi bi-clock-history"></i>
                            History Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Page Title -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Riwayat Transaksi Saya</h1>
                <p class="text-gray-600">
                    Kelola dan pantau semua transaksi penyewaan Anda
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-container px-4 pb-8">
        <!-- Filter Section -->
        <div class="filter-section fade-in">
            <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
                <!-- Filter Buttons -->
                <div class="flex flex-wrap gap-2">
                    <button onclick="filterTransactions('all')"
                        class="filter-btn active">
                        Semua
                    </button>
                    <button onclick="filterTransactions('proses_sewa')"
                        class="filter-btn">
                        Sedang Disewa
                    </button>
                    <button onclick="filterTransactions('selesai')"
                        class="filter-btn">
                        Selesai
                    </button>
                    <button onclick="filterTransactions('pending')"
                        class="filter-btn">
                        Menunggu
                    </button>
                </div>

                <!-- Search Box -->
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari transaksi...">
                </div>
            </div>
        </div>

        @if ($transactions->isEmpty())
        <!-- Empty State -->
        <div class="empty-state fade-in">
            <div class="empty-state-icon">
                <i class="bi bi-receipt"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Belum Ada Transaksi</h3>
            <p class="text-gray-600 mb-6">
                Mulai sewa laptop pertama Anda dan lihat riwayatnya di sini
            </p>
            <a href="{{ url('/#sewa') }}"
                class="action-btn bg-amber-500 text-white hover:bg-amber-600">
                <i class="bi bi-bag-check"></i>
                Sewa Sekarang
            </a>
        </div>
        @else
        <!-- Transactions List -->
        <div class="space-y-3" id="transactionsContainer">
            @foreach ($transactions as $trx)
            <div class="transaction-card fade-in"
                data-status="{{ $trx->status }}"
                data-laptop="{{ strtolower($trx->laptop->name ?? '') }}">

                <!-- Header Section -->
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-3">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 text-lg mb-2">
                            {{ $trx->laptop->name ?? 'Laptop Tidak Ditemukan' }}
                        </h3>
                        <div class="flex items-center gap-4 text-sm text-gray-600 flex-wrap">
                            <span class="flex items-center gap-1">
                                <i class="bi bi-box"></i>
                                {{ $trx->jumlah }} unit
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-calendar"></i>
                                {{ \Carbon\Carbon::parse($trx->tgl_mulai)->format('d M Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="bi bi-clock"></i>
                                {{ $trx->durasi }} {{ ucfirst($trx->durasi_type) }}
                            </span>
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="text-lg font-bold text-green-600 mb-2">
                            Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                        </div>
                        @php
                        $statusConfig = [
                        'pending' => ['bg-yellow-100 text-yellow-800', 'bi-clock'],
                        'approved' => ['bg-blue-100 text-blue-800', 'bi-check-circle'],
                        'proses_sewa' => ['bg-indigo-100 text-indigo-800', 'bi-laptop'],
                        'menunggu_pengembalian' => ['bg-purple-100 text-purple-800', 'bi-arrow-left-right'],
                        'pengembalian_diterima' => ['bg-green-100 text-green-800', 'bi-check-lg'],
                        'terkena_denda' => ['bg-red-100 text-red-800', 'bi-exclamation-triangle'],
                        'selesai' => ['bg-gray-100 text-gray-800', 'bi-archive'],
                        ];
                        $config = $statusConfig[$trx->status] ?? $statusConfig['pending'];
                        @endphp
                        <span class="status-badge {{ $config[0] }}">
                            <i class="{{ $config[1] }}"></i>
                            {{ ucfirst(str_replace('_', ' ', $trx->status)) }}
                        </span>
                    </div>
                </div>

                <!-- Status Message -->
                <div class="bg-gray-50 rounded-lg p-3 mb-3">
                    @if ($trx->status == 'pending')
                    <div class="flex items-center gap-2 text-yellow-700 text-sm">
                        <i class="bi bi-info-circle"></i>
                        <span>Sedang diproses. Info selanjutnya akan dikirim via email.</span>
                    </div>
                    @elseif($trx->status == 'approved')
                    <div class="flex items-center gap-2 text-blue-700 text-sm">
                        <i class="bi bi-check-circle"></i>
                        <span>Disetujui. Silakan melakukan pembayaran di tempat dan ambil laptop.</span>
                    </div>
                    @elseif($trx->status == 'proses_sewa')
                    <div class="flex items-center gap-2 text-indigo-700 text-sm">
                        <i class="bi bi-laptop"></i>
                        <span>Laptop sedang Anda gunakan. Kembalikan sesuai jadwal.</span>
                    </div>
                    @elseif($trx->status == 'menunggu_pengembalian')
                    <div class="flex items-center gap-2 text-purple-700 text-sm">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Menunggu konfirmasi pengembalian dari admin. Cek email Anda.</span>
                    </div>
                    @elseif($trx->status == 'pengembalian_diterima')
                    <div class="flex items-center gap-2 text-green-700 text-sm">
                        <i class="bi bi-check-lg"></i>
                        <span>Pengembalian diterima. Terima kasih!</span>
                    </div>
                    @elseif($trx->status == 'terkena_denda')
                    <div class="flex items-center gap-2 text-red-700 text-sm">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Denda sebesar <strong>Rp {{ number_format($trx->denda, 0, ',', '.') }}</strong>.</span>
                    </div>
                    @endif
                </div>

                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tanggal Selesai</div>
                        <div class="info-value">
                            @if ($trx->tgl_selesai)
                            {{ \Carbon\Carbon::parse($trx->tgl_selesai)->format('d M Y') }}
                            @else
                            <span class="text-gray-400">Belum ditentukan</span>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pengembalian</div>
                        <div class="info-value">
                            {{ $trx->tgl_pengembalian ? \Carbon\Carbon::parse($trx->tgl_pengembalian)->format('d M Y') : '-' }}
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Catatan</div>
                        <div class="info-value">{{ $trx->catatan ?? 'Tidak ada catatan' }}</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pt-3 border-t border-gray-200">
                    <div class="flex flex-wrap gap-2">
                        <!-- Invoice Awal untuk SEMUA status kecuali cancelled -->
                        @if ($trx->status !== 'cancelled')
                        <a href="{{ route('transactions.invoice', $trx->id) }}"
                            class="action-btn bg-blue-500 text-white hover:bg-blue-600">
                            <i class="bi bi-file-earmark-text"></i>
                            Invoice Awal
                        </a>
                        @endif

                        <!-- Tombol Kembalikan untuk proses_sewa yang sudah melewati tanggal selesai -->
                        @if ($trx->status === 'proses_sewa' )
                        <a href="{{ route('transactions.showReturnForm', $trx->id) }}"
                            class="action-btn bg-green-500 text-white hover:bg-green-600">
                            <i class="bi bi-arrow-repeat"></i>
                            Kembalikan Laptop
                        </a>
                        @endif

                        <!-- Invoice Final untuk transaksi yang sudah selesai -->
                        @if (in_array($trx->status, ['pengembalian_diterima', 'terkena_denda', 'selesai']))
                        <a href="{{ route('transactions.finalInvoice', $trx->id) }}"
                            class="action-btn bg-green-600 text-white hover:bg-green-700">
                            <i class="bi bi-file-earmark-check"></i>
                            Invoice Final
                        </a>
                        @endif
                    </div>

                    <!-- Rating Section -->
                    <div class="flex items-center gap-2">
                        @if ($trx->status === 'selesai')
                        @if (!$trx->rating)
                        <button onclick="openRatingModal({{ $trx->id }})"
                            class="action-btn bg-amber-500 text-white hover:bg-amber-600">
                            <i class="bi bi-star-fill"></i>
                            Beri Rating
                        </button>
                        @else
                        <div class="text-center p-2 bg-amber-50 rounded-lg border border-amber-200">
                            <div class="star-rating text-amber-500 text-xs mb-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $trx->rating >= $i ? '-fill' : '' }}"></i>
                                    @endfor
                            </div>
                            <p class="text-gray-600 text-xs italic">"{{ $trx->komentar }}"</p>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Modal Report -->
    <div id="reportModal" class="modal-overlay hidden">
        <div class="modal-content fade-in">
            <form id="reportForm" action="{{ route('transactions.report.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="bi bi-flag-fill text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Laporkan Masalah</h3>
                </div>

                <div class="modal-body space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Transaksi</label>
                        <select name="transaction_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">-- Pilih Transaksi --</option>
                            @foreach ($transactions as $trx)
                            <option value="{{ $trx->id }}">
                                {{ $trx->laptop->name ?? 'Laptop tidak ditemukan' }}
                                ({{ ucfirst(str_replace('_', ' ', $trx->status)) }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subjek Laporan</label>
                        <input type="text" name="subject" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Laptop rusak atau aplikasi error" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Masalah</label>
                        <textarea name="message" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" rows="4" placeholder="Ceritakan masalah yang Anda alami..." required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti (opsional)</label>
                        <input type="file" name="image" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeReportModal()" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors font-medium">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Rating -->
    <div id="ratingModal" class="modal-overlay hidden">
        <div class="modal-content fade-in">
            <form id="ratingForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h3 class="text-lg font-bold text-gray-900">Beri Rating</h3>
                </div>

                <div class="modal-body text-center space-y-4">
                    <input type="hidden" name="rating" id="ratingValue" value="0">
                    <div class="star-rating">
                        @for ($i = 1; $i <= 5; $i++)
                            <i id="star-{{ $i }}" class="bi bi-star" onclick="setRating({{ $i }})"></i>
                            @endfor
                    </div>
                    <textarea name="komentar" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Bagaimana pengalaman Anda menyewa laptop ini?" rows="3"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeRatingModal()" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors font-medium">
                        Kirim Rating
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Filter Functions
        function filterTransactions(status) {
            const transactions = document.querySelectorAll('.transaction-card');
            const filterButtons = document.querySelectorAll('.filter-btn');

            // Update active button
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            event.target.classList.add('active');

            // Filter transactions
            transactions.forEach(transaction => {
                if (status === 'all' || transaction.dataset.status === status) {
                    transaction.style.display = 'block';
                    setTimeout(() => {
                        transaction.style.opacity = '1';
                    }, 10);
                } else {
                    transaction.style.opacity = '0';
                    setTimeout(() => {
                        transaction.style.display = 'none';
                    }, 200);
                }
            });
        }

        // Search Functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const transactions = document.querySelectorAll('.transaction-card');

            transactions.forEach(transaction => {
                const laptopName = transaction.dataset.laptop;
                const transactionText = transaction.textContent.toLowerCase();

                if (laptopName.includes(searchTerm) || transactionText.includes(searchTerm)) {
                    transaction.style.display = 'block';
                    setTimeout(() => {
                        transaction.style.opacity = '1';
                    }, 10);
                } else {
                    transaction.style.opacity = '0';
                    setTimeout(() => {
                        transaction.style.display = 'none';
                    }, 200);
                }
            });
        });

        // Modal Functions
        function openReportModal() {
            document.getElementById('reportModal').classList.remove('hidden');
        }

        function closeReportModal() {
            document.getElementById('reportModal').classList.add('hidden');
        }

        let selectedRating = 0;

        function openRatingModal(trxId) {
            document.getElementById('ratingForm').action = `/transactions/${trxId}/rate`;
            document.getElementById('ratingModal').classList.remove('hidden');
        }

        function closeRatingModal() {
            document.getElementById('ratingModal').classList.add('hidden');
            setRating(0);
        }

        function setRating(value) {
            selectedRating = value;
            document.getElementById('ratingValue').value = value;
            for (let i = 1; i <= 5; i++) {
                const star = document.getElementById(`star-${i}`);
                if (i <= value) {
                    star.classList.add("bi-star-fill", "text-amber-500");
                    star.classList.remove("bi-star", "text-gray-300");
                } else {
                    star.classList.add("bi-star", "text-gray-300");
                    star.classList.remove("bi-star-fill", "text-amber-500");
                }
            }
        }

        // Close modals on outside click
        document.addEventListener('click', function(e) {
            if (e.target.id === 'reportModal') closeReportModal();
            if (e.target.id === 'ratingModal') closeRatingModal();
        });

        // Close modals on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeReportModal();
                closeRatingModal();
            }
        });
    </script>
</body>

</html>