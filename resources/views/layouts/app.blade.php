<!doctype html>
<html lang="en">
<!-- [Head] start -->

<!-- Mirrored from demo.dashboardpack.com/admindek-html/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 06 Sep 2025 12:13:09 GMT -->

<head>
    <title>Menu admin sisewa</title>
    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta name="description"
        content="Admindek - Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components for admin panels and web applications." />
    <meta name="keywords"
        content="Admindek - Bootstrap 5 admin template, responsive dashboard, dark mode, RTL support, admin panel, UI components, web application template, modern dashboard" />
    <meta name="author" content="DashboardPack.com" />
    <meta name="theme-color" content="#1e293b" />
    <meta name="color-scheme" content="light dark" />

    <!-- [Open Graph] -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Analytics Dashboard | Admindek Dashboard Template" />
    <meta property="og:description"
        content="Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components." />
    <meta property="og:site_name" content="Admindek" />

    <!-- [Twitter/X Card] -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Analytics Dashboard | Admindek Dashboard Template" />
    <meta name="twitter:description"
        content="Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components." />

    <!-- [Favicon] icons -->
    <link rel="icon" href="{{ asset('images/logo2.png') }}" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="{{ asset('assets/images/apple-touch-icon.png') }}" />
    <link rel="manifest" href="{{ asset('assets/images/site.html') }}" />

    <!-- map-vector css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/jsvectormap.min.css') }}" />

    <!-- [Font] Family -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap"
        rel="stylesheet" />

    <!-- [phosphor Icons] -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/phosphor-icons.css') }}" />

    <!-- [Tabler Icons] -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/tabler-icons.min.css') }}" />

    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}" />


    <!-- [Vite Development Scripts] -->
    <!-- Development script removed for production -->
    <style>
        .logo1 {
            width: 80px;
            /* diperbesar dari 40px */
            height: auto;
            /* tetap proporsional */
        }

        .brand-text {
            color: #ffffff;
            /* teks putih */
            font-weight: bold;
            font-size: 1.2rem;
            /* bisa diperbesar sesuai kebutuhan */
        }

        /* Styling untuk navbar aktif */
        .pc-item.active .pc-link {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            position: relative;
        }

        .pc-item.active .pc-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background-color: #4680ff;
            border-radius: 0 4px 4px 0;
        }

        .pc-item.active .pc-micon {
            color: #4680ff;
        }

        .pc-item.active .pc-mtext {
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    @if (Auth::user()->role === 'admin')
    <!-- [ Sidebar Menu ] start -->
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header d-flex align-items-center gap-2">
                <a href="#" class="b-brand d-flex align-items-center gap-2">
                    <img src="{{ asset('images/logo2.png') }}" class="logo1" alt="logo" />
                    <span class="brand-text">SEWAQU</span>
                </a>
            </div>



            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption">
                        <label data-i18n="Navigation">Navigation</label>
                    </li>

                    <!-- Dashboard -->
                    <li class="pc-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-house-line"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Dashboard">Dashboard</span>
                        </a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label data-i18n="Admin Panel">Admin Panel</label>
                        <i class="ph ph-book-open-text"></i>
                    </li>

                    <!-- Data Users -->
                    <li class="pc-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-user-gear"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Data users">Data users</span>
                        </a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label data-i18n="Admin Menu">Admin Menu</label>
                        <i class="ph ph-book-open-text"></i>
                    </li>

                    <!-- Data Laptops -->
                    <li class="pc-item {{ request()->routeIs('laptops.index') ? 'active' : '' }}">
                        <a href="{{ route('laptops.index') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-laptop"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Data laptops">Data laptops</span>
                        </a>
                    </li>

                    <!-- Data Transactions -->
                    <li class="pc-item {{ request()->routeIs('admin.transactions') ? 'active' : '' }}">
                        <a href="{{ route('admin.transactions') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-money-wavy"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Data transactions">Data transactions</span>
                        </a>
                    </li>

                    <!-- Data Questions -->
                    <li class="pc-item {{ request()->routeIs('questions.index') ? 'active' : '' }}">
                        <a href="{{ route('questions.index') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-question"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Data questions">Data questions</span>
                        </a>
                    </li>

                    <!-- Data Reports -->
                    <li class="pc-item {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.reports.index') }}" class="pc-link">
                            <span class="pc-micon"><i class="ph ph-flag"></i></span>
                            <span class="pc-mtext">Data Reports</span>
                        </a>
                    </li>
                    
                    <!-- Data Ratings -->
                    <li class="pc-item {{ request()->routeIs('admin.ratings.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.ratings.index') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="ph ph-star"></i>
                            </span>
                            <span class="pc-mtext">Data Ratings</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->
    <!-- [ Header Topbar ] start -->
    <header class="pc-header">
        <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item pc-sidebar-collapse">
                        <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                            <i class="ph ph-list"></i>
                        </a>
                    </li>
                    <li class="pc-h-item pc-sidebar-popup">
                        <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                            <i class="ph ph-list"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- [Mobile Media Block end] -->
            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ph ph-bell"></i>
                            @if ($notifs->count() > 0)
                            <span class="badge bg-success pc-h-badge">{{ $notifs->count() }}</span>
                            @endif
                        </a>

                        <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown">
                            <!-- Header -->
                            <div class="dropdown-header d-flex align-items-center justify-content-between">
                                <h5 class="m-0">Notifications</h5>
                                <a href="#!" class="btn btn-link btn-sm">Mark all read</a>
                            </div>

                            <!-- Body -->
                            <div class="dropdown-body text-wrap header-notification-scroll position-relative"
                                style="max-height: calc(100vh - 215px)">
                                <p class="text-span">Terbaru</p>

                                @forelse($notifs as $notif)
                                <div class="card bg-transparent mb-2 border-0">
                                    <div class="card-body p-3 rounded"
                                        style="background: rgba(var(--bs-light-rgb), 0.3); transition: all 0.2s ease;"
                                        onmouseover="this.style.background='rgba(var(--bs-primary-rgb), 0.05)'"
                                        onmouseout="this.style.background='rgba(var(--bs-light-rgb), 0.3)'">
                                        <div class="d-flex">
                                            <!-- Icon -->
                                            <div class="flex-shrink-0">
                                                @php
                                                $icon = 'ph-bell';
                                                $color = 'text-muted';
                                                $bg = 'rgba(107,114,128,0.1)';

                                                if (
                                                $notif['tipe'] === 'Transaksi' &&
                                                $notif['status'] === 'pending'
                                                ) {
                                                $icon = 'ph-credit-card';
                                                $color = 'text-success';
                                                $bg = 'rgba(16,185,129,0.1)';
                                                } elseif (
                                                $notif['tipe'] === 'Transaksi' &&
                                                $notif['status'] === 'menunggu_pengembalian'
                                                ) {
                                                $icon = 'ph-arrow-counter-clockwise';
                                                $color = 'text-primary';
                                                $bg = 'rgba(59,130,246,0.1)';
                                                } elseif ($notif['tipe'] === 'Pertanyaan') {
                                                $icon = 'ph-chat-text';
                                                $color = 'text-warning';
                                                $bg = 'rgba(234,179,8,0.15)';
                                                } elseif ($notif['tipe'] === 'Laporan') {
                                                $icon = 'ph-megaphone';
                                                $color = 'text-danger';
                                                $bg = 'rgba(239,68,68,0.15)';
                                                }
                                                @endphp

                                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width: 40px; height: 40px; background-color: {{ $bg }};">
                                                    <i class="ph {{ $icon }} {{ $color }}"
                                                        style="font-size:16px;"></i>
                                                </div>
                                            </div>

                                            <!-- Content -->
                                            <div class="flex-grow-1 ms-3">
                                                <span class="float-end text-sm text-muted">
                                                    {{ \Carbon\Carbon::parse($notif['waktu'])->diffForHumans() }}
                                                </span>
                                                <h6 class="text-body mb-1 fw-bold">
                                                    {{ $notif['tipe'] }}
                                                </h6>
                                                <p class="mb-0">{{ $notif['judul'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <span class="block px-4 py-2 text-gray-500">Tidak ada notifikasi</span>
                                @endforelse
                            </div>

                            <!-- Footer -->
                            <div class="text-center py-2">
                                <a href="#!" class="link-danger">Clear all Notifications</a>
                            </div>
                        </div>
                    </li>



                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" data-bs-auto-close="outside"
                            aria-expanded="false">
                            <i class="ph ph-gear"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header flex items-center gap-2">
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

                                {{-- 🔹 Info User --}}
                                @if (Auth::user()->name && Auth::user()->role)
                                <div class="flex flex-col">
                                    <h6 class="mb-0 font-semibold text-gray-800">{{ Auth::user()->name }}</h6>
                                    <small class="text-muted">{{ Auth::user()->email }}</small>
                                </div>
                                @else
                                <h6 class="mb-0 text-gray-700">Guest</h6>
                                @endif
                            </div>


                            <a href="{{ route('profile') }}" class="dropdown-item">
                                <i class="ph ph-user-circle"></i>
                                <span>Profile & Settings</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ url('/') }}" class="dropdown-item">
                                <i class="ph ph-house-line"></i>
                                <span>Landing Page</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('logout') }}" class="dropdown-item text-danger">
                                <i class="ph ph-sign-out"></i>
                                <span>Sign Out</span>
                            </a>
                        </div>
                    </li>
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
                </ul>
            </div>
        </div>
    </header>
    <!-- [ Header ] end -->

    @endif

    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <main class="p-6 flex-1 overflow-auto">

                {{-- ✅ Alert global sukses & error --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="ph ph-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="ph ph-x-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                {{-- ✅ Konten halaman --}}
                @yield('content')

            </main>
        </div>
    </div>

    </div>
    </div>

    <!-- [Page Specific JS] start -->
    <!-- apexcharts js -->
    <script data-cfasync="false" src="{{ asset('cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js') }}">
    </script>
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>

    <!-- Vector maps -->
    <script src="{{ asset('assets/js/plugins/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/world.js') }}"></script>

    <!-- Enhanced Dashboard Widgets -->
    <script src="{{ asset('assets/js/widgets/world-low.js') }}"></script>
    <script src="{{ asset('assets/js/widgets/device-chart.js') }}"></script>
    <script src="{{ asset('assets/js/widgets/happy-sad-ball.js') }}"></script>

    <!-- Custom Enhanced Dashboard JS -->
    <script>
        // Enhanced KPI Cards with mini charts
        const kpiCharts = {
            totalRevenue: {
                chart: {
                    type: 'line',
                    width: 80,
                    height: 50,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    data: [31, 40, 28, 51, 42, 85, 77]
                }],
                stroke: {
                    width: 2,
                    colors: ['#ffffff']
                },
                tooltip: {
                    enabled: false
                }
            },
            activeUsers: {
                chart: {
                    type: 'area',
                    width: 80,
                    height: 50,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    data: [11, 32, 45, 32, 34, 52, 41]
                }],
                fill: {
                    colors: ['#ffffff'],
                    opacity: 0.3
                },
                stroke: {
                    colors: ['#ffffff']
                },
                tooltip: {
                    enabled: false
                }
            },
            orders: {
                chart: {
                    type: 'bar',
                    width: 80,
                    height: 50,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    data: [47, 45, 54, 38, 56, 24, 65]
                }],
                colors: ['#ffffff'],
                tooltip: {
                    enabled: false
                }
            },
            conversion: {
                chart: {
                    type: 'line',
                    width: 80,
                    height: 50,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    data: [15, 75, 47, 65, 55, 70, 85]
                }],
                stroke: {
                    width: 2,
                    colors: ['#ffffff'],
                    curve: 'smooth'
                },
                tooltip: {
                    enabled: false
                }
            }
        };

        Object.keys(kpiCharts).forEach(chartId => {
            const element = document.querySelector(`#${chartId.replace(/([A-Z])/g, '-$1').toLowerCase()}-chart`);
            if (element) new ApexCharts(element, kpiCharts[chartId]).render();
        });

        // Real-time Analytics Chart
        const realTimeOptions = {
            chart: {
                type: 'area',
                height: 350,
                animations: {
                    enabled: true,
                    easing: 'linear',
                    dynamicAnimation: {
                        speed: 1000
                    }
                },
                toolbar: {
                    show: false
                }
            },
            series: [{
                    name: 'Sessions',
                    data: [31, 40, 28, 51, 42, 85, 77, 95, 87, 73, 69, 85]
                },
                {
                    name: 'Page Views',
                    data: [87, 76, 65, 89, 95, 76, 89, 67, 78, 95, 87, 92]
                }
            ],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },
            colors: ['#4680ff', '#04a9f5'],
            fill: {
                opacity: 0.3
            },
            stroke: {
                curve: 'smooth'
            }
        };

        if (document.querySelector('#real-time-chart')) new ApexCharts(document.querySelector('#real-time-chart'),
            realTimeOptions).render();

        // Performance Metrics Charts
        const performanceCharts = {
            salesPerformance: {
                chart: {
                    type: 'radialBar',
                    height: 120
                },
                series: [87],
                colors: ['#4680ff'],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '70%'
                        },
                        dataLabels: {
                            show: false
                        }
                    }
                }
            },
            customerSatisfaction: {
                chart: {
                    type: 'donut',
                    height: 120
                },
                series: [4.8, 1.2],
                colors: ['#2ed8b6', '#e9ecef'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%'
                        }
                    }
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            },
            systemUptime: {
                chart: {
                    type: 'radialBar',
                    height: 120
                },
                series: [99.9],
                colors: ['#ffb64d'],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '70%'
                        },
                        dataLabels: {
                            show: false
                        }
                    }
                }
            },
            apiResponse: {
                chart: {
                    type: 'line',
                    height: 120,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    data: [247, 251, 245, 249, 243, 247, 250, 248, 247]
                }],
                stroke: {
                    curve: 'smooth',
                    colors: ['#04a9f5']
                }
            }
        };

        Object.keys(performanceCharts).forEach(chartId => {
            const element = document.querySelector(`#${chartId.replace(/([A-Z])/g, '-$1').toLowerCase()}`);
            if (element) new ApexCharts(element, performanceCharts[chartId]).render();
        });

        // Revenue Trends Chart
        const revenueTrendsOptions = {
            chart: {
                type: 'line',
                height: 300,
                toolbar: {
                    show: false
                }
            },
            series: [{
                    name: 'Actual Revenue',
                    data: [44, 55, 57, 56, 61, 58, 63, 60, 66, 75, 85, 89]
                },
                {
                    name: 'Forecast',
                    data: [null, null, null, null, null, null, null, null, 66, 78, 88, 95]
                },
                {
                    name: 'Target',
                    data: [50, 60, 65, 70, 75, 80, 85, 90, 95, 100, 105, 110]
                }
            ],
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },
            colors: ['#4680ff', '#2ed8b6', '#ffb64d'],
            stroke: {
                curve: 'smooth',
                dashArray: [0, 5, 0]
            },
            fill: {
                type: 'solid',
                opacity: 0.1
            },
            markers: {
                size: 4,
                strokeWidth: 2,
                strokeColors: '#fff',
                hover: {
                    size: 6
                }
            },
            legend: {
                show: true,
                position: 'top',
                horizontalAlign: 'right'
            },
            grid: {
                borderColor: '#e9ecef',
                strokeDashArray: 3
            }
        };

        if (document.querySelector('#revenue-trends')) new ApexCharts(document.querySelector('#revenue-trends'),
            revenueTrendsOptions).render();

        // CPU and Memory Usage Charts
        const systemCharts = {
            cpuUsage: {
                chart: {
                    type: 'radialBar',
                    height: 60,
                    width: 60
                },
                series: [67],
                colors: ['#f44336'],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '50%'
                        },
                        dataLabels: {
                            show: false
                        }
                    }
                }
            },
            memoryUsage: {
                chart: {
                    type: 'radialBar',
                    height: 60,
                    width: 60
                },
                series: [82],
                colors: ['#ff9800'],
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '50%'
                        },
                        dataLabels: {
                            show: false
                        }
                    }
                }
            }
        };

        Object.keys(systemCharts).forEach(chartId => {
            const element = document.querySelector(`#${chartId.replace(/([A-Z])/g, '-$1').toLowerCase()}`);
            if (element) new ApexCharts(element, systemCharts[chartId]).render();
        });

        // Timeline styles for activity feed
        const style = document.createElement('style');
        style.textContent = `
        .timeline { position: relative; padding-left: 20px; }
        .timeline::before { content: ''; position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: #e9ecef; }
        .timeline-item { position: relative; margin-bottom: 20px; }
        .timeline-marker { position: absolute; left: -26px; top: 5px; width: 12px; height: 12px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 2px #e9ecef; }
        .timeline-content { background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 3px solid #4680ff; }
    `;
        document.head.appendChild(style);
    </script>
    <!-- [Page Specific JS] end -->

    <!-- Required JS -->
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/i18next.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/i18nextHttpBackend.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/multi-lang.js') }}"></script>

    <!-- Theme Configuration Scripts -->
    <script>
        layout_change('light');
        change_box_container('false');
        layout_caption_change('true');
        layout_rtl_change('false');
        preset_change('preset-1');
        layout_theme_sidebar_change('false');
    </script>

</body>
@stack('scripts')

<!-- [Body] end -->

<!-- Mirrored from demo.dashboardpack.com/admindek-html/ by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 06 Sep 2025 12:14:12 GMT -->

</html>