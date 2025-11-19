<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Peminjaman Leptop SEWAQU</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/phosphor-icons@1.4.2/src/css/icons.css">

    <!-- =======================================================
  * Template Name: Dewi
  * Template URL: https://bootstrapmade.com/dewi-free-multi-purpose-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <!-- Logo -->
            <a href="" class="flex items-center me-auto">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo SEWAQU" class="h-20 w-auto max-h-none">
            </a>

            <!-- Menu Navigasi -->
            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#sewa">Sewa</a></li>
                    <li><a href="#contact">Contact</a></li>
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
                            @auth
                            @if (Auth::user()->foto)
                            <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                class="rounded-circle border border-2 border-white shadow-sm"
                                style="width: 42px; height: 42px; object-fit: cover;">
                            @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true" alt="Foto Profil"
                                class="rounded-circle border border-2 border-white shadow-sm"
                                style="width: 42px; height: 42px; object-fit: cover;">
                            @endif
                            @endauth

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

            <style>
                .hover-shadow {
                    transition: all 0.3s ease;
                }

                .hover-shadow:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                    background: rgba(255, 255, 255, 0.1) !important;
                }

                .transition-all {
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }

                .dropdown-menu {
                    animation: dropdownFadeIn 0.2s ease-out;
                }

                @keyframes dropdownFadeIn {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }

                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .dropdown-item {
                    transition: all 0.2s ease;
                    border-radius: 8px;
                    margin: 2px 8px;
                    width: auto;
                }

                .dropdown-item:hover {
                    background: rgba(59, 130, 246, 0.1);
                    transform: translateX(2px);
                }

                .cta-btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
                    color: white;
                }

                /* Responsive */
                @media (max-width: 768px) {
                    .dropdown-menu {
                        position: fixed !important;
                        top: auto !important;
                        left: 50% !important;
                        transform: translateX(-50%) !important;
                        width: 90vw !important;
                        max-width: 300px !important;
                    }
                }
            </style>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background position-relative">

            <!-- Carousel Background -->
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-inner">
                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <div class="hero-background" style="background-image: url('{{ asset('assets/img/bg1.jpg') }}');"></div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <div class="hero-background" style="background-image: url('{{ asset('assets/img/bg2.jpg') }}');"></div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="carousel-item">
                        <div class="hero-background" style="background-image: url('{{ asset('assets/img/bg3.jpg') }}');"></div>
                    </div>
                    <!-- Slide 4 -->
                    <div class="carousel-item">
                        <div class="hero-background" style="background-image: url('{{ asset('assets/img/bg4.jpg') }}');"></div>
                    </div>
                    <!-- Slide 5 -->
                    <div class="carousel-item">
                        <div class="hero-background" style="background-image: url('{{ asset('assets/img/bg5.jpg') }}');"></div>
                    </div>
                </div>

                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>

                <!-- Carousel Indicators -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
            </div>

            <!-- Konten di atas carousel -->
            <div class="container d-flex flex-column align-items-center hero-content">
                <h2 data-aos="fade-up" data-aos-delay="100">
                    @auth
                    Selamat datang, {{ Auth::user()->name }}
                    @else
                    Temukan Laptop Sesuai Kebutuhanmu
                    @endauth
                </h2>
                <p data-aos="fade-up" data-aos-delay="200">
                    Laptop yang sudah terjamin kualitasnya dan harganya yang sangat terjangkau.
                </p>
                <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="#sewa" class="btn-get-started animate-pulse">Sewa Laptop Sekarang ➝</a>
                </div>

                <style>
                    .btn-get-started {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                        color: white;
                        padding: 12px 30px;
                        border-radius: 50px;
                        text-decoration: none;
                        font-weight: 600;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                        position: relative;
                        overflow: hidden;
                    }

                    /* Animasi Pulse */
                    .animate-pulse {
                        animation: pulse 2s infinite;
                    }

                    @keyframes pulse {
                        0% {
                            transform: scale(1);
                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                        }

                        50% {
                            transform: scale(1.05);
                            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
                        }

                        100% {
                            transform: scale(1);
                            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                        }
                    }
                </style>
            </div>

        </section>

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container">

                <div class="row gy-4">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <h3>Layanan Sewa Laptop Profesional dan Fleksibel</h3>
                        <img src="assets/img/about.jpg" class="img-fluid rounded-4 mb-4" alt="Sewa Laptop">
                        <p>Kami menyediakan layanan sewa laptop dengan berbagai tipe dan spesifikasi sesuai kebutuhan
                            Anda, mulai dari pekerjaan kantoran hingga gaming.</p>
                        <p>Kami memastikan semua laptop dalam kondisi prima, siap pakai, dan layanan kami cepat serta
                            mudah diakses. Nikmati pengalaman menyewa tanpa ribet dengan harga terjangkau dan
                            fleksibilitas durasi sewa harian, mingguan, atau bulanan.</p>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                        <div class="content ps-0 ps-lg-5">
                            <p class="fst-italic">
                                Solusi tepat untuk kebutuhan laptop Anda, kapan saja dan di mana saja.
                            </p>
                            <ul>
                                <li><i class="bi bi-check-circle-fill"></i> <span>Laptop terbaru dengan spesifikasi
                                        lengkap untuk kerja dan gaming.</span></li>
                                <li><i class="bi bi-check-circle-fill"></i> <span>Proses sewa mudah dan cepat, tanpa
                                        ribet.</span></li>
                                <li><i class="bi bi-check-circle-fill"></i> <span>Dukungan pelanggan siap membantu
                                        kapan saja.</span></li>
                            </ul>
                            <p>
                                Semua laptop kami telah diperiksa kualitasnya dan dilengkapi garansi selama masa sewa,
                                sehingga Anda bisa fokus pada pekerjaan atau hiburan tanpa khawatir.
                            </p>

                            <div class="position-relative mt-4">
                                <img src="assets/img/about-2.jpg" class="img-fluid rounded-4"
                                    alt="Layanan Sewa Laptop">
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Stats Section -->
        <section id="stats" class="stats section light-background py-12">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center gy-4">

                    <!-- Total User -->
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card text-center shadow rounded-3 p-4 bg-white">
                            <div class="icon-wrapper bg-blue-100 mx-auto mb-3">
                                <i class="bi bi-person-circle text-primary"></i>
                            </div>
                            <span data-purecounter-start="0" data-purecounter-end="{{ $totalUsers }}"
                                data-purecounter-duration="1" class="purecounter fs-3 fw-bold d-block"></span>
                            <p class="mb-0 text-secondary">Total User</p>
                        </div>
                    </div>

                    <!-- Total Cars -->
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card text-center shadow rounded-3 p-4 bg-white">
                            <div class="icon-wrapper bg-orange-100 mx-auto mb-3">
                                <i class="bi bi-laptop text-warning"></i>
                            </div>
                            <span data-purecounter-start="0" data-purecounter-end="{{ $totalCars }}" 
                                data-purecounter-duration="1" class="purecounter fs-3 fw-bold d-block"></span>
                            <p class="mb-0 text-secondary">Total Mobil</p>
                        </div>
                    </div>

                    <!-- Total Sewa Aktif -->
                    <div class="col-lg-3 col-md-6">
                        <div class="stats-card text-center shadow rounded-3 p-4 bg-white">
                            <div class="icon-wrapper bg-green-100 mx-auto mb-3">
                                <i class="bi bi-broadcast text-success"></i>
                            </div>
                            <span data-purecounter-start="0" data-purecounter-end="{{ $activeKentals }}" 
                                data-purecounter-duration="1" class="purecounter fs-3 fw-bold d-block"></span>
                            <p class="mb-0 text-secondary">Total Sewa Aktif</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="#" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Waktu Sewa Laptop</h2>
                <p>Kami menyediakan layanan sewa laptop sesuai kebutuhan Anda</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-5">

                    <!-- Harian -->
                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-1.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-calendar-day"></i>
                                </div>
                                <h3>Sewa Harian</h3>
                                <p>Anda bisa menyewa laptop hanya untuk satu hari sesuai kebutuhan mendadak atau proyek
                                    singkat.</p>
                            </div>
                        </div>
                    </div><!-- End Harian -->

                    <!-- Mingguan -->
                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-2.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-calendar-week"></i>
                                </div>
                                <h3>Sewa Mingguan</h3>
                                <p>Ideal untuk kebutuhan proyek atau pekerjaan jangka menengah, tersedia paket sewa per
                                    minggu.</p>
                            </div>
                        </div>
                    </div><!-- End Mingguan -->

                    <!-- Bulanan -->
                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-3.jpg" class="img-fluid" alt="">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="bi bi-calendar3"></i>
                                </div>
                                <h3>Sewa Bulanan</h3>
                                <p>Cocok untuk penggunaan jangka panjang, seperti untuk perusahaan atau pelajar yang
                                    membutuhkan laptop sebulan penuh.</p>
                            </div>
                        </div>
                    </div><!-- End Bulanan -->

                </div>
            </div>

        </section><!-- End Services Section -->

        <!-- Clients Section -->
        <section id="services" class="clients section light-background">

            <div class="container" data-aos="fade-up">

                <div class="row gy-4">

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-1.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-2.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-3.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-4.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-5.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-6 client-logo">
                        <img src="assets/img/clients/client-6.png" class="img-fluid" alt="">
                    </div><!-- End Client Item -->

                </div>

            </div>

        </section><!-- /Clients Section -->

        <!-- Features Section -->
        <section id="features" class="features section">

            <div class="container">

                <ul class="nav nav-tabs row d-flex" data-aos="fade-up" data-aos-delay="100">
                    <li class="nav-item col-3">
                        <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#features-tab-1">
                            <i class="bi bi-journal-check"></i>
                            <h4 class="d-none d-lg-block">Syarat Sewa</h4>
                        </a>
                    </li>
                    <li class="nav-item col-3">
                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <h4 class="d-none d-lg-block">Ketentuan Pengembalian</h4>
                        </a>
                    </li>
                    <li class="nav-item col-3">
                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-3">
                            <i class="bi bi-shield-check"></i>
                            <h4 class="d-none d-lg-block">Keamanan</h4>
                        </a>
                    </li>
                    <li class="nav-item col-3">
                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-tab-4">
                            <i class="bi bi-headset"></i>
                            <h4 class="d-none d-lg-block">Dukungan Teknis</h4>
                        </a>
                    </li>
                </ul><!-- End Tab Nav -->

                <div class="tab-content" data-aos="fade-up" data-aos-delay="200">

                    <!-- Syarat Sewa -->
                    <div class="tab-pane fade active show" id="features-tab-1">
                        <div class="row">
                            <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                                <h3>Syarat Sewa Laptop</h3>
                                <p class="fst-italic">
                                    Agar proses sewa lancar, pelanggan harus memenuhi persyaratan berikut:
                                </p>
                                <ul>
                                    <li><i class="bi bi-check2-all"></i> Membawa identitas resmi (KTP/SIM) saat
                                        mengambil laptop.</li>
                                    <li><i class="bi bi-check2-all"></i> Menandatangani kontrak sewa sebelum menerima
                                        laptop.</li>
                                    <li><i class="bi bi-check2-all"></i> Melakukan pembayaran sesuai durasi sewa.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2 text-center">
                                <img src="assets/img/working-1.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div><!-- End Syarat Sewa -->

                    <!-- Ketentuan Pengembalian -->
                    <div class="tab-pane fade" id="features-tab-2">
                        <div class="row">
                            <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                                <h3>Ketentuan Pengembalian</h3>
                                <p class="fst-italic">
                                    Pastikan laptop dikembalikan sesuai kesepakatan agar tidak ada biaya tambahan.
                                </p>
                                <ul>
                                    <li><i class="bi bi-check2-all"></i> Dikembalikan tepat waktu sesuai durasi sewa.
                                    </li>
                                    <li><i class="bi bi-check2-all"></i> Kondisi laptop sama seperti saat diterima
                                        (lengkap & aman).</li>
                                    <li><i class="bi bi-check2-all"></i> Segera laporkan kerusakan sebelum
                                        pengembalian.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2 text-center">
                                <img src="assets/img/working-2.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div><!-- End Ketentuan Pengembalian -->

                    <!-- Keamanan -->
                    <div class="tab-pane fade" id="features-tab-3">
                        <div class="row">
                            <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                                <h3>Keamanan Laptop</h3>
                                <p class="fst-italic">
                                    Laptop diperiksa dan direset sebelum diserahkan untuk memastikan aman dan siap
                                    digunakan.
                                </p>
                                <ul>
                                    <li><i class="bi bi-check2-all"></i> Semua laptop diperiksa dan direset sebelum
                                        disewa.</li>
                                    <li><i class="bi bi-check2-all"></i> Data & software yang dibutuhkan telah diinstal
                                        sebelumnya.</li>
                                    <li><i class="bi bi-check2-all"></i> Pelanggan bertanggung jawab menjaga laptop
                                        selama sewa.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2 text-center">
                                <img src="assets/img/working-3.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div><!-- End Keamanan -->

                    <!-- Dukungan Teknis -->
                    <div class="tab-pane fade" id="features-tab-4">
                        <div class="row">
                            <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0">
                                <h3>Dukungan Teknis</h3>
                                <p class="fst-italic">
                                    Tim kami siap membantu agar pelanggan nyaman menggunakan laptop selama masa sewa.
                                </p>
                                <ul>
                                    <li><i class="bi bi-check2-all"></i> Bantuan instalasi software sebelum
                                        pengambilan.</li>
                                    <li><i class="bi bi-check2-all"></i> Tips & troubleshooting selama masa sewa.</li>
                                    <li><i class="bi bi-check2-all"></i> Kontak admin siap membantu jika ada
                                        pertanyaan.</li>
                                </ul>
                            </div>
                            <div class="col-lg-6 order-1 order-lg-2 text-center">
                                <img src="assets/img/working-4.jpg" alt="" class="img-fluid">
                            </div>
                        </div>
                    </div><!-- End Dukungan Teknis -->

                </div>

            </div>

        </section><!-- End Features Section -->

        <!-- Services 2 Section -->
        <section id="layanan" class="services-2 section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Layanan Kami</h2>
                <p>Cek layanan sewa laptop terbaik dari kami</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-building icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Ambil Laptop di
                                        Kantor</a></h4>
                                <p class="description">Setelah transaksi disetujui, datang langsung ke kantor untuk
                                    mengambil laptop yang disewa.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-calendar3 icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Durasi Sewa Fleksibel</a>
                                </h4>
                                <p class="description">Pilih durasi sewa sesuai kebutuhan: harian, mingguan, atau
                                    bulanan.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-laptop icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Beragam Jenis Laptop</a>
                                </h4>
                                <p class="description">Tersedia laptop gaming, kantor, dan Macbook untuk mendukung
                                    semua kebutuhan Anda.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-headset icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Dukungan Teknis diKantor</a></h4>
                                <p class="description">Jika ada kendala teknis, tim kami siap membantu saat Anda mengambil laptop di kantor.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-shield-check icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Laptop Aman & Terjamin</a></h4>
                                <p class="description">Semua laptop diperiksa dan direset sebelum diserahkan, sehingga aman dan siap digunakan.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
                        <div class="service-item d-flex position-relative h-100">
                            <i class="bi bi-check-circle icon flex-shrink-0"></i>
                            <div>
                                <h4 class="title"><a href="#" class="stretched-link">Proses Sewa Mudah</a></h4>
                                <p class="description">Pesan online, pilih laptop dan durasi sewa, lalu datang ke kantor untuk mengambil laptop Anda.</p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                </div>

            </div>

        </section><!-- /Services 2 Section -->

        <!-- Testimonials Section -->
        <section id="testimonials" class="testimonials section dark-background">
            <img src="images/1600w-9Lb_95wb7p4.jpg" class="testimonials-bg" alt="">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                        {
                            "loop": true,
                            "speed": 600,
                            "autoplay": {
                                "delay": 5000
                            },
                            "slidesPerView": "auto",
                            "pagination": {
                                "el": ".swiper-pagination",
                                "type": "bullets",
                                "clickable": true
                            }
                        }
                    </script>

                    <div class="swiper-wrapper">
                        @forelse ($reviews as $rev)
                        <div class="swiper-slide">
                            <div class="testimonial-item text-center">
                                @if ($rev->user && $rev->user->foto)
                                <img src="{{ asset('uploads/' . $rev->user->foto) }}" class="testimonial-img"
                                    alt="{{ $rev->user->name }}">
                                @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($rev->user->name ?? 'User') }}"
                                    class="testimonial-img" alt="User">
                                @endif

                                <h3>{{ $rev->user->name ?? 'Anonim' }}</h3>
                                <h4>Pelanggan</h4>

                                <div class="stars mb-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                        class="bi bi-star{{ $rev->rating >= $i ? '-fill text-warning' : '' }}"></i>
                                        @endfor
                                </div>

                                <p>
                                    <i class="bi bi-quote quote-icon-left"></i>
                                    <span>{{ $rev->komentar }}</span>
                                    <i class="bi bi-quote quote-icon-right"></i>
                                </p>
                            </div>
                        </div>
                        @empty
                        <div class="swiper-slide">
                            <div class="testimonial-item text-center">
                                <h3>Belum ada ulasan</h3>
                                <p>Belum ada pelanggan yang memberikan review.</p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <!-- Booking System Section -->
        <section id="booking-system" class="services section bg-gray-100 py-10">

            <div class="container" data-aos="fade-up">

                <div class="section-title text-center mb-10">
                    <h2 class="text-3xl font-bold">Cara Menyewa Laptop</h2>
                    <p class="text-gray-600 mt-2">Ikuti langkah-langkah berikut agar proses pemesanan dan pengembalian
                        laptop lancar</p>
                </div>

                <div class="row gy-5">

                    <!-- Step 1 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="100">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">1</div>
                            <h4 class="font-semibold text-lg mb-2">Isi Formulir Pemesanan</h4>
                            <p class="text-gray-600">Isi data diri lengkap, termasuk KTP, jumlah laptop, durasi sewa,
                                dan informasi lain yang dibutuhkan.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">2</div>
                            <h4 class="font-semibold text-lg mb-2">Verifikasi Admin</h4>
                            <p class="text-gray-600">Admin akan mengecek data Anda. Jika disetujui, Anda akan dihubungi
                                untuk melakukan pembayaran dan mengambil laptop di kantor.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">3</div>
                            <h4 class="font-semibold text-lg mb-2">Laptop Digunakan</h4>
                            <p class="text-gray-600">Status transaksi Anda akan berubah menjadi <b>"Sedang Sewa"</b>.
                                Gunakan laptop sesuai durasi sewa yang telah ditentukan.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="400">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">4</div>
                            <h4 class="font-semibold text-lg mb-2">Ajukan Pengembalian</h4>
                            <p class="text-gray-600">Klik tombol <b>"Pengembalian"</b> sebelum waktu sewa habis. Bawa
                                laptop ke kantor dan isi form kondisi laptop.</p>
                        </div>
                    </div>

                    <!-- Step 5 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="500">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">5</div>
                            <h4 class="font-semibold text-lg mb-2">Pengecekan oleh Admin</h4>
                            <p class="text-gray-600">Admin akan memeriksa kondisi laptop. Jika ada kerusakan atau
                                keterlambatan, denda akan diterapkan sesuai aturan.</p>
                        </div>
                    </div>

                    <!-- Step 6 -->
                    <div class="col-lg-4 col-md-6 text-center" data-aos="fade-up" data-aos-delay="600">
                        <div class="p-6 bg-white shadow rounded-lg h-full">
                            <div class="text-blue-600 text-4xl font-bold mb-4">6</div>
                            <h4 class="font-semibold text-lg mb-2">Transaksi Selesai</h4>
                            <p class="text-gray-600">Setelah pengecekan selesai, status transaksi berubah menjadi
                                <b>"Selesai"</b>. Proses sewa resmi berakhir dan laptop berhasil dikembalikan.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- Laptop Section -->
        <section id="sewa" class="py-12 bg-gray-50">
            <!-- Section Title -->
            <div class="container mx-auto text-center mb-10 px-4" data-aos="fade-up">
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 mb-2">Laptop yang Tersedia</h2>
                <p class="text-gray-600 text-base sm:text-lg">Pilih brand laptop yang ingin disewa</p>
            </div>

            <!-- Brand Logos -->
            <div class="container mx-auto mb-12 px-4" data-aos="fade-up">
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-6 place-items-center">
                <a href="{{ route('cars.brand', 'toyota') }}">
                    <img src="assets/img/clients/toyota-logo.png" class="car-logo" alt="TOYOTA" />
                </a>
                    <a href="{{ route('laptops.brand', 'dell') }}">
                        <img src="assets/img/clients/client-2.png" class="laptop-logo" alt="ROG">
                    </a>
                    <a href="{{ route('laptops.brand', 'asus') }}">
                        <img src="assets/img/clients/client-3.png" class="laptop-logo" alt="ASUS">
                    </a>
                    <a href="{{ route('laptops.brand', 'macbook') }}">
                        <img src="assets/img/clients/client-4.png" class="laptop-logo" alt="MACBOOK">
                    </a>
                    <a href="{{ route('laptops.brand', 'acer') }}">
                        <img src="assets/img/clients/client-5.png" class="laptop-logo" alt="ACER">
                    </a>
                    <a href="{{ route('laptops.brand', 'lenovo') }}">
                        <img src="assets/img/clients/client-6.png" class="laptop-logo" alt="LENOVO">
                    </a>
                </div>
            </div>

            <!-- Rekomendasi Section -->
            <div class="container mx-auto text-center mb-8 px-4" data-aos="fade-up">
                <p class="text-gray-600 text-base sm:text-lg">Rekomendasi Laptop untuk Disewa</p>
            </div>

            <!-- Grid Laptop -->
           <!-- Grid Cars -->
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    @foreach($cars->shuffle()->take(8) as $car)
                        <!-- Content untuk setiap mobil -->
                        <div class="car-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                            <img src="{{ asset('storage/' . $car->gambar) }}" alt="{{ $car->nama_mobil }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-lg mb-2">{{ $car->nama_mobil }}</h3>
                                <p class="text-gray-600 mb-2">{{ $car->merk }}</p>
                                <p class="text-primary font-bold text-lg">Rp {{ number_format($car->harga, 0, ',', '.') }}/hari</p>
                                <button class="mt-3 w-full bg-primary text-white py-2 rounded hover:bg-primary-dark transition-colors">
                                    Sewa Sekarang
                                </button>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-4 mt-12">
                <!-- Tombol Refresh -->
                <button onclick="refreshPage()"
                    class="group bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-300 flex items-center gap-3 hover:shadow-xl hover:-translate-y-1">
                    <i class="bi bi-arrow-clockwise text-lg group-hover:rotate-180 transition-transform duration-500"></i>
                    <span class="font-semibold">Refresh</span>
                </button>

                <!-- Semua Mobil -->
                <a href="{{ route('laptops.all') }}"
                    class="group bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-300 flex items-center gap-3 hover:shadow-xl hover:-translate-y-1">
                    <i class="bi bi-laptop text-lg group-hover:scale-110 transition-transform duration-300"></i>
                    <span class="font-semibold">Semua Mobil</span>
                </a>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <p>Hubungi kami jika ada pertanyaan </p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">
                    <div class="col-lg-6 ">
                        <div class="row gy-4">

                            <div class="col-lg-12">
                                <div class="info-item d-flex flex-column justify-content-center align-items-center"
                                    data-aos="fade-up" data-aos-delay="200">
                                    <i class="bi bi-geo-alt"></i>
                                    <h3>Address</h3>
                                    <p>JL.Padasuka, Bandung, Jawa barat</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="col-md-6">
                                <div class="info-item d-flex flex-column justify-content-center align-items-center"
                                    data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-telephone"></i>
                                    <h3>Call Us</h3>
                                    <p>+62 814 1422 7621</p>
                                </div>
                            </div><!-- End Info Item -->

                            <div class="col-md-6">
                                <div class="info-item d-flex flex-column justify-content-center align-items-center"
                                    data-aos="fade-up" data-aos-delay="400">
                                    <i class="bi bi-envelope"></i>
                                    <h3>Email Us</h3>
                                    <p>ptsewaqu@gmail.com</p>
                                </div>
                            </div><!-- End Info Item -->

                        </div>
                    </div>

                    <div class="col-lg-6">
                        @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endif

                        <form action="{{ route('questions.store') }}" method="POST">
                            @csrf
                            <div class="row gy-4">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="Your Email" required>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject"
                                        required>
                                </div>
                                <div class="col-md-12">
                                    <textarea name="message" rows="4" class="form-control" placeholder="Message" required></textarea>
                                </div>
                                <div class="col-md-12 text-center">
                                    <button type="submit"
                                        class="bg-orange-500 text-white font-semibold px-6 py-2 rounded hover:bg-orange-600 transition-colors">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div><!-- End Contact Form -->
                </div>
            </div>
        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">SEWAQU</span>
                    </a>
                    <div class="footer-contact pt-3">
                        <p>Padasuka</p>
                        <p>Bandung, Jawa barat</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>+62 814 1422 7621</span></p>
                        <p><strong>Email:</strong> <span>ptsewaqu@gmail.com</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href=""><i class="bi bi-twitter-x"></i></a>
                        <a href=""><i class="bi bi-facebook"></i></a>
                        <a href=""><i class="bi bi-instagram"></i></a>
                        <a href=""><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Home</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">About us</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Services</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Privacy policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Web Design</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Web Development</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Product Management</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Marketing</a></li>
                        <li><i class="bi bi-chevron-right"></i> <a href="#">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12 footer-newsletter">
                    <h4>Our Newsletter</h4>
                    <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
                    <form action="forms/newsletter.php" method="post" class="php-email-form">
                        <div class="newsletter-form"><input type="email" name="email"><input type="submit"
                                value="Subscribe"></div>
                        <div class="loading">Loading</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                    </form>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">SEWAQU</strong> <span>All Rights Reserved</span>
            </p>
            <div class="credits">
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
                    href=“https://themewagon.com>ThemeWagon
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

    <style>
        /* Hero Section Styles dengan Carousel */
        .hero {
            position: relative;
            overflow: hidden;
            height: 100vh;
        }

        .carousel {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .carousel-inner,
        .carousel-item {
            height: 100%;
        }

        .hero-background {
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: brightness(60%);
            transition: transform 0.8s ease;
        }

        .carousel-item.active .hero-background {
            transform: scale(1.05);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            text-align: center;
        }

        /* Carousel Controls Customization */
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            margin: 0 20px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .carousel-indicators {
            bottom: 30px;
        }

        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 5px;
            background-color: rgba(255, 255, 255, 0.5);
            border: none;
        }

        .carousel-indicators button.active {
            background-color: white;
        }

        .btn-get-started {
            display: inline-block;
            padding: 12px 30px;
            background-color: #007bff;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-get-started:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        /* Laptop Logo Styles */
        .laptop-logo {
            width: 100px;
            height: 70px;
            object-fit: contain;
            filter: grayscale(30%);
            transition: all 0.3s ease;
        }

        .laptop-logo:hover {
            filter: grayscale(0%);
            transform: scale(1.1);
        }

        @media (max-width: 640px) {
            .laptop-logo {
                width: 80px;
                height: 60px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 40px;
                height: 40px;
                margin: 0 10px;
            }
        }

        /* Line clamp for descriptions */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Stats Section Improvements */
        .stats-card {
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Service Items Improvements */
        .service-item {
            transition: transform 0.3s ease;
        }

        .service-item:hover {
            transform: translateY(-5px);
        }

        /* Testimonials Improvements */
        .testimonial-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin: 10px;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .hero h2 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .btn-get-started {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>

    <script>
        function refreshPage() {
            window.location.reload();
        }

        // Initialize AOS
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    once: true,
                    duration: 800,
                });
            }

            // Auto-rotate carousel
            const heroCarousel = document.getElementById('heroCarousel');
            if (heroCarousel) {
                const carousel = new bootstrap.Carousel(heroCarousel, {
                    interval: 4000,
                    wrap: true
                });
            }
        });
    </script>

</body>

</html>