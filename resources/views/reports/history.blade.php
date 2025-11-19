<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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

        .header {
            background: rgba(19, 25, 33, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .report-card {
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }

        .report-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-1px);
        }

        .status-badge {
            transition: all 0.2s ease;
        }

        .action-btn {
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .modal-content {
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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

<body class="text-gray-800 bg-gray-50">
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

    <!-- Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('transactions.my') }}"
                        class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="bi bi-arrow-left"></i>
                        <span class="font-medium">Kembali</span>
                    </a>
                    <div class="h-6 w-px bg-gray-300"></div>
                    <nav class="text-sm text-gray-600">
                        <a href="{{ route('transactions.my') }}" class="hover:text-gray-900">Riwayat Transaksi</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-900 font-medium">Riwayat Laporan</span>
                    </nav>
                </div>

                <a href="{{ url('/transactions/my') }}"
                    class="action-btn inline-flex items-center gap-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 text-sm font-medium">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Transaksi
                </a>
            </div>

            <div class="mt-4">
                <h1 class="text-2xl font-bold text-gray-900">Riwayat Laporan Saya</h1>
                <p class="text-gray-600 mt-1">Kelola dan pantau semua laporan yang Anda kirimkan</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        @if($reports->isEmpty())
        <div class="fade-in bg-white rounded-xl border border-gray-200 p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="bi bi-flag text-2xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Laporan</h3>
            <p class="text-gray-600 mb-6">Anda belum mengirimkan laporan apapun</p>
            <a href="{{ url('/transactions/my') }}"
                class="inline-flex items-center gap-2 bg-blue-500 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-600 transition-colors">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Transaksi
            </a>
        </div>
        @else
        <div class="space-y-4">
            @foreach($reports as $r)
            <div class="report-card bg-white rounded-xl border border-gray-200 p-6 fade-in">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Info Utama -->
                    <div class="lg:col-span-8">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg mb-2">{{ $r->subject }}</h3>
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($r->message, 100) }}</p>

                                <div class="flex items-center gap-4 text-sm text-gray-500 flex-wrap">
                                    <span class="flex items-center gap-1">
                                        <i class="bi bi-calendar"></i>
                                        {{ $r->created_at->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <i class="bi bi-clock"></i>
                                        {{ $r->created_at->format('H:i') }}
                                    </span>
                                    @if($r->image)
                                    <span class="flex items-center gap-1 text-blue-600">
                                        <i class="bi bi-image"></i>
                                        Memiliki foto
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-col items-end gap-2">
                                @if($r->status == 'Menunggu Balasan Admin')
                                <span class="status-badge inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    <i class="bi bi-clock"></i>
                                    Menunggu
                                </span>
                                @elseif($r->status == 'Dibalas Admin')
                                <span class="status-badge inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="bi bi-check-circle"></i>
                                    Dibalas
                                </span>
                                @else
                                <span class="status-badge inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    {{ $r->status }}
                                </span>
                                @endif

                                @if($r->admin_reply)
                                <button onclick="openReplyModal({{ $r->id }})"
                                    class="action-btn inline-flex items-center gap-2 bg-blue-500 text-white px-3 py-1 rounded-lg hover:bg-blue-600 text-sm font-medium">
                                    <i class="bi bi-chat-text"></i>
                                    Lihat Balasan
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Actions -->
                    <div class="lg:col-span-4 border-l border-gray-200 pl-6">
                        <div class="space-y-3">
                            <!-- Foto -->
                            <div>
                                <label class="font-medium text-gray-700 text-sm mb-2 block">Bukti Foto</label>
                                @if($r->image)
                                <a href="{{ asset('storage/' . $r->image) }}" target="_blank"
                                    class="action-btn inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-200 text-sm font-medium">
                                    <i class="bi bi-eye"></i>
                                    Lihat Foto
                                </a>
                                @else
                                <span class="text-gray-400 text-sm">Tidak ada foto</span>
                                @endif
                            </div>

                            <!-- Status Info -->
                            <div>
                                <label class="font-medium text-gray-700 text-sm mb-2 block">Status Laporan</label>
                                <div class="text-sm text-gray-600">
                                    @if($r->status == 'Menunggu Balasan Admin')
                                    <div class="flex items-center gap-2 text-yellow-600">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Menunggu tanggapan admin</span>
                                    </div>
                                    @elseif($r->status == 'Dibalas Admin')
                                    <div class="flex items-center gap-2 text-green-600">
                                        <i class="bi bi-check-circle"></i>
                                        <span>Sudah dibalas admin</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Balasan -->
            @if($r->admin_reply)
            <div id="replyModal{{ $r->id }}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
                <div class="modal-content bg-white rounded-xl max-w-2xl w-full fade-in">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-chat-text text-blue-600"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Balasan dari Admin</h3>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subjek Laporan</label>
                            <p class="text-gray-900 font-medium">{{ $r->subject }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan Anda</label>
                            <p class="text-gray-600 bg-gray-50 rounded-lg p-3">{{ $r->message }}</p>
                        </div>

                        <div class="border-t border-gray-200 pt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Balasan Admin</label>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="text-gray-700 leading-relaxed">
                                    {!! nl2br(e($r->admin_reply)) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border-t border-gray-200">
                        <button type="button" onclick="closeReplyModal({{ $r->id }})"
                            class="w-full bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors font-medium">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>
        @endif
    </div>

    <script>
        // Modal Functions
        function openReplyModal(reportId) {
            document.getElementById(`replyModal${reportId}`).classList.remove('hidden');
        }

        function closeReplyModal(reportId) {
            document.getElementById(`replyModal${reportId}`).classList.add('hidden');
        }

        // Close modals on outside click
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('fixed')) {
                e.target.classList.add('hidden');
            }
        });

        // Close modals on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="replyModal"]').forEach(modal => {
                    modal.classList.add('hidden');
                });
            }
        });
    </script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>