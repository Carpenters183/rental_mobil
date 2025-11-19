<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Laptop {{ ucfirst($brand) }} | SEWAQU</title>

    <!-- Favicon -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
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

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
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

        .brand-header {
            background: linear-gradient(135deg, rgba(19, 25, 33, 0.95), #ffffffff);
            color: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            font-weight: bold;
            color: #3b82f6;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 8px;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .filter-tag {
            display: inline-flex;
            align-items: center;
            background: rgba(19, 25, 33, 0.95);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            margin: 0.5rem;
            font-size: 0.875rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6b7280;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #cbd5e1;
        }

        .brand-logos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            place-items: center;
            margin-bottom: 2rem;
        }

        @media (min-width: 640px) {
            .brand-logos-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (min-width: 768px) {
            .brand-logos-grid {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .brand-logo-link {
            transition: all 0.3s ease;
        }

        .brand-logo-link:hover {
            transform: scale(1.1);
        }

        .brand-logo-image {
            width: 60px;
            height: 60px;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .brand-logo-link:hover .brand-logo-image {
            filter: grayscale(0%);
            opacity: 1;
        }

        /* PERBAIKAN DROPDOWN NAVBAR UNTUK MOBILE */
        .dropdown-menu {
            z-index: 9999 !important;
        }

        /* Dropdown untuk desktop - tetap normal */
        @media (min-width: 769px) {
            .dropdown-menu {
                position: absolute !important;
                /* UKURAN DROPDOWN DIPERKECIL SESUAI GAMBAR */
                min-width: 180px !important;
                width: 180px !important;
            }
            
            /* Menyesuaikan padding dan font size untuk ukuran yang lebih kecil */
            .dropdown-menu .dropdown-item {
                padding: 0.5rem 0.75rem !important;
                font-size: 0.85rem !important;
            }
            
            /* Menyesuaikan ukuran ikon dan teks */
            .dropdown-menu .dropdown-icon {
                width: 24px !important;
                height: 24px !important;
            }
            
            .dropdown-menu .dropdown-icon i {
                font-size: 0.8rem !important;
            }
            
            /* Menyesuaikan header profil */
            .dropdown-menu .px-3 {
                padding-left: 0.75rem !important;
                padding-right: 0.75rem !important;
            }
        }

        /* Dropdown untuk mobile - panjang ke bawah */
        @media (max-width: 768px) {
            .dropdown-menu {
                position: fixed !important;
                top: 80px !important;
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                border-radius: 0 !important;
                margin-top: 0 !important;
                border: none !important;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }
            
            /* Container dropdown untuk mobile */
            .dropdown .dropdown-menu {
                transform: none !important;
            }
            
            .back-btn {
                font-size: 1rem !important;
                padding: 0.5rem 1rem !important;
            }

            .brand-header {
                padding: 1.5rem;
            }

            .brand-logo {
                width: 60px;
                height: 60px;
            }

            .brand-logo-image {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>

<body>

    <!-- Header - DROPDOWN DIPERBAIKI UNTUK MOBILE -->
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

            <!-- Bagian Login / Profil - DROPDOWN DIPERBAIKI UNTUK MOBILE -->
            <div class="ms-auto position-relative">
                @guest
                <!-- Jika belum login -->
                <a href="{{ route('login') }}" class="cta-btn">Masuk</a>
                @else
                <!-- Jika sudah login -->
                <div class="dropdown">
                    <button class="btn p-0 border-0" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-display="static">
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
                        style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px);" aria-labelledby="userDropdown">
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
<br><br>
    <div class="container mx-auto px-6 pb-12">
        <!-- Header Brand -->
        <div class="brand-header">
            <div class="brand-logo">
                @php
                    $brandLogo = '';
                    switch(strtolower($brand)) {
                        case 'msi':
                            $brandLogo = 'client-1.png';
                            break;
                        case 'dell':
                            $brandLogo = 'client-2.png';
                            break;
                        case 'asus':
                            $brandLogo = 'client-3.png';
                            break;
                        case 'macbook':
                            $brandLogo = 'client-4.png';
                            break;
                        case 'acer':
                            $brandLogo = 'client-5.png';
                            break;
                        case 'lenovo':
                            $brandLogo = 'client-6.png';
                            break;
                        default:
                            $brandLogo = null;
                    }
                @endphp

                @if($brandLogo)
                    <img src="{{ asset('assets/img/clients/' . $brandLogo) }}" alt="{{ ucfirst($brand) }}" class="brand-logo-img">
                @else
                    {{ strtoupper(substr($brand, 0, 1)) }}
                @endif
            </div>
            <h1 class="text-3xl md:text-4xl font-bold mb-2">Laptop {{ ucfirst($brand) }}</h1>
            <p class="text-blue-100 text-lg">Temukan koleksi laptop {{ ucfirst($brand) }} terbaik untuk disewa</p>
        </div>

        <!-- Info Filter Aktif -->
        <div class="mb-6 text-center">
            <div class="filter-tag">
                <span>{{ ucfirst($brand) }}</span>
                <a href="{{ url('/#sewa') }}" class="ml-2 text-white hover:text-gray-200">
                    <i class="bi bi-x-circle"></i>
                </a>
            </div>
        </div>

        <!-- Grid Laptop -->
        <div class="container mx-auto px-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($laptops as $laptop)
        @php
            // Karena photo_path sudah array (dari casting), tidak perlu json_decode
            $photos = $laptop->photo_path ?? [];
            $firstPhoto = count($photos) > 0 ? asset('uploads/' . $photos[0]) : asset('images/default-laptop.jpg');
        @endphp

        <div onclick="window.location='{{ route('laptops.show', $laptop->id) }}';"
            class="group relative bg-white rounded-2xl shadow-md border-2 border-transparent transform transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-orange-600 cursor-pointer hover:scale-[1.02]">

            <!-- Gambar -->
            <div class="w-full aspect-[4/3] overflow-hidden rounded-t-2xl">
                <img src="{{ $firstPhoto }}"
                    alt="{{ $laptop->name }}"
                    class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105" />
            </div>

            <!-- Konten -->
            <div class="p-4 text-center">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800">{{ $laptop->name }}</h3>
                <p class="text-red-600 font-bold text-base sm:text-lg">
                    Rp {{ number_format($laptop->price_per_day, 0, ',', '.') }}/hari
                </p>
                <p class="text-gray-600 text-sm">Stock: {{ $laptop->stock }}</p>
                <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $laptop->deskripsi }}</p>
            </div>

            <!-- Status -->
            <div class="flex justify-center items-center px-4 pb-4">
                <span class="bg-blue-100 text-blue-700 text-xs font-medium px-3 py-1 rounded-full whitespace-nowrap">
                    {{ $laptop->stock > 0 ? 'Ready Stock' : 'Habis' }}
                </span>
            </div>
        </div>
        @empty
        <div class="empty-state col-span-4">
            <div class="empty-state-icon">
                <i class="bi bi-laptop"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">Tidak ada laptop {{ ucfirst($brand) }} ditemukan</h3>
            <p class="text-gray-600 mb-4">Maaf, saat ini tidak ada laptop merek {{ ucfirst($brand) }} yang tersedia.</p>
            <a href="{{ route('laptops.all') }}" 
               class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Lihat Semua Laptop
            </a>
        </div>
        @endforelse
    </div>
</div>

        <!-- Tombol Lihat Semua Laptop -->
        @if(count($laptops) > 0)
        <div class="text-center mt-8">
            <a href="{{ route('laptops.all') }}" 
               class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition inline-flex items-center">
                <i class="bi bi-grid-3x3-gap me-2"></i>
                Lihat Semua Laptop
            </a>
        </div>
        @endif
    </div>

<!-- JavaScript untuk Dropdown -->
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<script>
    // Inisialisasi AOS
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
        }

        // Pastikan dropdown Bootstrap berfungsi dengan baik
        const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
        const dropdownList = [...dropdownElementList].map(dropdownToggleEl => new bootstrap.Dropdown(dropdownToggleEl));
        
        // Handle klik di luar dropdown untuk menutupnya di mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dropdown => {
                    if (!dropdown.parentElement.contains(e.target)) {
                        const dropdownInstance = bootstrap.Dropdown.getInstance(dropdown.previousElementSibling);
                        if (dropdownInstance) {
                            dropdownInstance.hide();
                        }
                    }
                });
            }
        });
    });
</script>
</body>

</html>