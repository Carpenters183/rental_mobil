<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $laptop->name }} | Detail Laptop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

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
        body {
            background: white;
            font-family: "Amazon Ember", Arial, sans-serif;
            padding-top: 100px;
            margin: 0;
        }

        /* Header Styles - TRANSPARAN seperti di foto */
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

        .navmenu a:hover,
        .navmenu a.active {}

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

        .mobile-nav-toggle {
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #FFA41C;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Dropdown Menu Styling */
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 0.5rem 0;
            min-width: 200px;
        }

        .dropdown-item {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            color: #333;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
            color: #000;
        }

        .dropdown-divider {
            margin: 0.3rem 0;
        }

        /* User Profile in Dropdown */
        .user-profile-dropdown {
            border: none;
            background: transparent !important;
            padding: 0.25rem 0.5rem;
        }

        .user-profile-dropdown:hover {
            background: rgba(255, 255, 255, 0.1) !important;
        }

        .user-profile-dropdown:focus {
            box-shadow: none !important;
        }

        /* Amazon-style header */
        .amazon-header {
            background: #131921;
            color: white;
            padding: 0.5rem 0;
        }

        /* Breadcrumb */
        .breadcrumb {
            font-size: 0.875rem;
            color: #007185;
            padding: 0.75rem 0;
            margin-top: 2rem;
        }

        .breadcrumb a:hover {
            color: #c7511f;
            text-decoration: underline;
        }

        /* Left side - thumbnails and main image */
        .image-left-side {
            display: flex;
            gap: 10px;
            position: relative;
        }

        .image-container {
            position: relative;
            width: 400px;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #ddd;
            cursor: crosshair;
            overflow: hidden;
        }

        .main-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        /* Zoom lens */
        .zoom-lens {
            position: absolute;
            width: 100px;
            height: 100px;
            border: 2px solid #888;
            background: rgba(255, 255, 255, 0.4);
            pointer-events: none;
            display: none;
            z-index: 10;
        }

        /* Zoom result - DI KANAN (menimpa area deskripsi) */
        .zoom-result {
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid #ddd;
            background: white;
            display: none;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 20;
            left: 430px;
            top: 0;
        }

        .zoom-image {
            position: absolute;
            max-width: none;
            transform-origin: top left;
        }

        /* Thumbnails - VERTICAL di kiri */
        .thumbnail-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .thumbnail-item {
            width: 60px;
            height: 60px;
            border: 1px solid #ddd;
            cursor: pointer;
            padding: 4px;
            transition: all 0.2s;
        }

        .thumbnail-item:hover {
            border-color: #007185;
            box-shadow: 0 0 3px rgba(0, 113, 133, 0.5);
        }

        .thumbnail-item.active {
            border: 2px solid #007185;
            box-shadow: 0 0 3px rgba(0, 113, 133, 0.8);
        }

        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Product info */
        .product-title {
            font-size: 1.5rem;
            font-weight: 400;
            color: #0F1111;
            line-height: 1.3;
        }

        .price-section {
            padding: 1rem 0;
        }

        .price-main {
            color: #B12704;
            font-size: 1.75rem;
        }

        .price-original {
            text-decoration: line-through;
            color: #565959;
            font-size: 0.875rem;
        }

        /* Buttons */
        .btn-amazon {
            background: #FFD814;
            border: 1px solid #FCD200;
            border-radius: 8px;
            padding: 0.625rem;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
            font-weight: 500;
        }

        .btn-amazon:hover {
            background: #F7CA00;
            border-color: #F2C200;
        }

        .btn-secondary {
            background: #FFA41C;
            border: 1px solid #FF8F00;
            border-radius: 8px;
            padding: 0.625rem;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
            color: #0F1111;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background: #FA8900;
            border-color: #E77600;
        }

        /* Info box */
        .info-box {
            border: 1px solid #D5D9D9;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .info-row {
            display: flex;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e7e7e7;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            width: 140px;
            color: #565959;
            font-size: 0.875rem;
        }

        .info-value {
            color: #0F1111;
            font-size: 0.875rem;
        }

        /* Modal Amazon Style - IMPROVED */
        .modal-amazon {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content-amazon {
            background: white;
            width: 100%;
            max-width: 1000px;
            max-height: 90vh;
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease-out;
        }

        /* Modal Gallery Layout - Thumbnails di kanan */
        .modal-gallery-container {
            display: flex;
            height: 100%;
        }

        .modal-main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            background: white;
            border-bottom: 1px solid #e7e7e7;
        }

        .modal-laptop-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0F1111;
            margin: 0;
        }

        .modal-counter {
            font-size: 0.875rem;
            color: #565959;
            font-weight: 500;
        }

        .modal-thumbnails-right {
            width: 120px;
            background: #f8f8f8;
            border-left: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal-thumbnails-header {
            padding: 1rem;
            background: white;
            border-bottom: 1px solid #e7e7e7;
        }

        .modal-thumbnails-header h4 {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0F1111;
            margin: 0;
        }

        .modal-thumbnails-list {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .modal-thumbnail-right {
            width: 100%;
            aspect-ratio: 1;
            border: 2px solid #ddd;
            cursor: pointer;
            padding: 4px;
            background: white;
            transition: all 0.2s;
            border-radius: 4px;
            position: relative;
            flex-shrink: 0;
        }

        .modal-thumbnail-right:hover {
            border-color: #007185;
            transform: scale(1.02);
        }

        .modal-thumbnail-right.active {
            border-color: #c45500;
            box-shadow: 0 0 5px rgba(196, 85, 0, 0.5);
        }

        .modal-thumbnail-right img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .thumbnail-overlay {
            position: absolute;
            top: 2px;
            right: 2px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* Modal Image Gallery - IMPROVED */
        .modal-main-image-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
            height: 500px;
            background: #f8f8f8;
            position: relative;
            flex: 1;
        }

        .modal-main-image-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: white;
            border: 1px solid #ddd;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.5rem;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: all 0.2s;
        }

        .modal-close:hover {
            background: #f0f0f0;
            transform: scale(1.1);
        }

        /* Modal Navigation Arrows */
        .modal-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #ddd;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.2s;
            z-index: 5;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-nav:hover {
            background: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transform: translateY(-50%) scale(1.1);
        }

        .modal-nav.prev {
            left: 2rem;
        }

        .modal-nav.next {
            right: calc(2rem + 120px);
            /* Account for thumbnails width */
        }

        /* Transaction Modal - IMPROVED */
        .transaction-modal {
            background: white;
            border-radius: 12px;
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            max-height: 90vh;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.3s ease-out;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .transaction-header {
            background: linear-gradient(to right, #232f3e, #131921);
            color: white;
            padding: 1.5rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .transaction-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
        }

        .transaction-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e7e7e7;
            display: flex;
            gap: 0.75rem;
            background: #f8f8f8;
            position: sticky;
            bottom: 0;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #0F1111;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d5d9d9;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #007185;
            box-shadow: 0 0 0 3px rgba(0, 113, 133, 0.2);
        }

        .form-input.error {
            border-color: #d13212;
            box-shadow: 0 0 0 3px rgba(209, 50, 18, 0.2);
        }

        .error-message {
            color: #d13212;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: none;
        }

        .price-summary {
            background: #f8f8f8;
            border-radius: 6px;
            padding: 1rem;
            margin: 1.25rem 0;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .price-row.total {
            font-weight: bold;
            font-size: 1.1rem;
            border-top: 1px solid #ddd;
            padding-top: 0.5rem;
            margin-top: 0.5rem;
            color: #B12704;
        }

        .file-upload {
            border: 2px dashed #d5d9d9;
            border-radius: 6px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .file-upload:hover {
            border-color: #007185;
            background: #f8f8f8;
        }

        .file-upload input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-icon {
            font-size: 2rem;
            color: #007185;
            margin-bottom: 0.5rem;
        }

        /* PERBAIKAN: Tombol yang jelas terlihat */
        .btn-cancel {
            background: #f0f0f0;
            border: 1px solid #d5d9d9;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            flex: 1;
            color: #0F1111;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn-cancel:hover {
            background: #e6e6e6;
            border-color: #a6a6a6;
        }

        .btn-submit {
            background: #FFD814;
            border: 1px solid #FCD200;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            flex: 1;
            color: #0F1111;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn-submit:hover {
            background: #F7CA00;
            border-color: #F2C200;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Review section - DITAMBAHKAN STYLING UNTUK BALASAN ADMIN */
        .review-card {
            border-top: 1px solid #e7e7e7;
            padding: 1.5rem 0;
        }

        .review-header {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 0.75rem;
        }

        .review-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
        }

        .review-info {
            flex: 1;
        }

        .reviewer-name {
            font-weight: 600;
            color: #0F1111;
            margin-bottom: 0.25rem;
        }

        .review-meta {
            font-size: 0.875rem;
            color: #565959;
            margin-bottom: 0.5rem;
        }

        .star-rating {
            color: #FFA41C;
            margin-bottom: 0.5rem;
        }

        .review-comment {
            color: #0F1111;
            line-height: 1.5;
            margin-bottom: 0.75rem;
            margin-left: 3.5rem;
        }

        /* Admin Reply - Simple Style - DITAMBAHKAN */
        .admin-reply {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 0.75rem;
            border-left: 3px solid rgba(0, 0, 0, 0.2);
        }

        .admin-reply-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .admin-badge {
            background: #000000ff;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .admin-reply-content {
            color: #2d3748;
            line-height: 1.5;
        }

        .admin-reply-time {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.5rem;
        }

        /* Spec table styling */
        .spec-table {
            width: 100%;
            border-collapse: collapse;
        }

        .spec-table tr {
            border-bottom: 1px solid #e7e7e7;
        }

        .spec-table td {
            padding: 8px 0;
        }

        .spec-label {
            width: 30%;
            color: #565959;
        }

        /* Feature items */
        .feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }

        .feature-icon {
            color: #3b82f6;
        }

        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #007185;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Mobile optimizations */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            .image-left-side {
                flex-direction: column-reverse;
            }

            .thumbnail-list {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 10px;
            }

            .image-container {
                width: 100%;
                height: 300px;
            }

            .zoom-result {
                display: none !important;
            }

            .modal-main-image-container {
                height: 300px;
                padding: 1rem;
            }

            .transaction-modal {
                margin: 0 10px;
            }

            .navmenu ul {
                flex-direction: column;
                gap: 1rem;
            }

            /* Responsive untuk review */
            .review-header {
                flex-direction: column;
                gap: 0.5rem;
            }

            .review-comment {
                margin-left: 0;
            }

            /* Mobile optimizations untuk layout baru */
            .modal-gallery-container {
                flex-direction: column;
            }

            .modal-thumbnails-right {
                width: 100%;
                height: auto;
                border-left: none;
                border-top: 1px solid #ddd;
            }

            .modal-thumbnails-list {
                flex-direction: row;
                overflow-x: auto;
                padding: 0.5rem;
            }

            .modal-thumbnail-right {
                width: 80px;
                height: 80px;
                flex-shrink: 0;
            }

            .modal-main-image-container {
                height: 300px;
                padding: 1rem;
            }

            .modal-content-amazon {
                max-width: 95vw;
            }

            .modal-header {
                padding: 0.75rem 1rem;
            }

            .modal-laptop-name {
                font-size: 1.1rem;
            }

            .modal-nav {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .modal-nav.prev {
                left: 1rem;
            }

            .modal-nav.next {
                right: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Header dengan keranjang - TRANSPARAN seperti di foto -->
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
                        <button class="btn p-0 border-0" type="button" id="userDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <div
                                class="d-flex align-items-center gap-2 bg-dark bg-opacity-25 px-3 py-2 rounded-pill border border-light border-opacity-25 hover-shadow transition-all">
                                @if (Auth::user()->foto)
                                    <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                        class="rounded-circle border border-2 border-white shadow-sm"
                                        style="width: 42px; height: 42px; object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true"
                                        alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm"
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
                                    @auth
                                        @if (Auth::user()->foto)
                                            <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                                class="rounded-circle border border-2 border-white shadow-sm"
                                                style="width: 42px; height: 42px; object-fit: cover;">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true"
                                                alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm"
                                                style="width: 42px; height: 42px; object-fit: cover;">
                                        @endif
                                    @endauth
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
                                <a class="dropdown-item d-flex align-items-center py-2"
                                    href="{{ route('transactions.my') }}">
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
                            @if (in_array(Auth::user()->role, ['admin', 'petugas']))
                                <li>
                                    <hr class="dropdown-divider my-1">
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center py-2"
                                        href="{{ route('dashboard') }}">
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
                                <a class="dropdown-item d-flex align-items-center py-2 text-danger"
                                    href="{{ route('logout') }}"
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
    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 breadcrumb mt-4">
        <a href="{{ url('/') }}">Home</a> ›
        <a href="{{ url('/#sewa') }}">Laptop</a> ›
        <a
            href="{{ route('laptops.brand', strtolower($laptop->brand ?? 'laptop')) }}">{{ $laptop->brand ?? 'Laptop' }}</a>
        ›
        <span class="text-gray-700">{{ $laptop->name }}</span>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Left: Images dengan thumbnail VERTICAL di kiri + ZOOM -->
            <div class="lg:col-span-5">
                <div class="image-zoom-wrapper">
                    <!-- Thumbnails dan Main Image -->
                    <div class="image-left-side">
                        @php
                            // FIXED: Karena photo_path sudah array (dari casting), tidak perlu json_decode
                            $mainPhotos = $laptop->photo_path ?? [];
                        @endphp

                        @if (count($mainPhotos) > 0)
                            <!-- Thumbnails VERTIKAL di kiri -->
                            <div class="thumbnail-list">
                                @foreach ($mainPhotos as $index => $photo)
                                    <div class="thumbnail-item {{ $index === 0 ? 'active' : '' }}"
                                        onclick="changeMainImage({{ $index }})"
                                        id="thumb{{ $index }}">
                                        <img src="{{ asset('uploads/' . $photo) }}"
                                            alt="{{ $laptop->name }} - view {{ $index + 1 }}" loading="lazy">
                                    </div>
                                @endforeach
                            </div>

                            <!-- Main Image with Zoom -->
                            <div class="image-container" id="imageContainer">
                                <img src="{{ asset('uploads/' . $mainPhotos[0]) }}" alt="{{ $laptop->name }}"
                                    class="main-image" id="mainImage" loading="eager">
                                <div class="zoom-lens" id="zoomLens"></div>
                            </div>

                            <!-- Zoom Result - DI KANAN (menimpa area deskripsi) -->
                            <div class="zoom-result" id="zoomResult">
                                <img src="{{ asset('uploads/' . ($mainPhotos[0] ?? '')) }}" class="zoom-image"
                                    id="zoomImage" alt="Zoom view of {{ $laptop->name }}" loading="eager">
                            </div>
                        @else
                            <img src="{{ asset('images/default-laptop.jpg') }}" alt="Default laptop image"
                                class="w-full" loading="lazy">
                        @endif
                    </div>
                </div>

                <p class="text-center text-sm text-gray-600 mt-2">
                    Arahkan kursor untuk zoom • Klik gambar untuk melihat detail lengkap
                </p>
            </div>

            <!-- Middle & Right: Product Info dan Action Buttons -->
            <div class="lg:col-span-7">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Middle: Product Specs -->
                    <div>
                        <h1 class="product-title mb-4">{{ $laptop->name }}</h1>

                        <!-- Rating -->
                        <div class="flex items-center gap-2 mb-4">
                            <div class="star-rating">
                                @if ($averageRating)
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $averageRating >= $i ? '-fill' : '' }}"></i>
                                    @endfor
                                @else
                                    <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i
                                        class="bi bi-star"></i><i class="bi bi-star"></i>
                                @endif
                            </div>
                            <span class="text-blue-600 text-sm">{{ $reviews->total() }} ratings</span>
                        </div>

                        <hr class="my-4">

                        <!-- Deskripsi -->
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold mb-2">Deskripsi</h2>
                            <p class="text-gray-700">{{ $laptop->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                        </div>

                        <!-- Spesifikasi Teknis -->
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold mb-2">Spesifikasi Teknis</h2>
                            <table class="spec-table">
                                @php
                                    // FIXED: Karena spec sudah array (dari casting), tidak perlu json_decode
                                    $specs = $laptop->spec ?? [];
                                @endphp
                                <tr>
                                    <td class="spec-label">Brand</td>
                                    <td>{{ $laptop->brand ?? 'N/A' }}</td>
                                </tr>
                                @if (isset($specs['processor']))
                                    <tr>
                                        <td class="spec-label">Processor</td>
                                        <td>{{ $specs['processor'] }}</td>
                                    </tr>
                                @endif
                                @if (isset($specs['ram']))
                                    <tr>
                                        <td class="spec-label">RAM</td>
                                        <td>{{ $specs['ram'] }}</td>
                                    </tr>
                                @endif
                                @if (isset($specs['vga']))
                                    <tr>
                                        <td class="spec-label">Graphics</td>
                                        <td>{{ $specs['vga'] }}</td>
                                    </tr>
                                @endif
                                @if (isset($specs['storage']))
                                    <tr>
                                        <td class="spec-label">Storage</td>
                                        <td>{{ $specs['storage'] }}</td>
                                    </tr>
                                @endif
                                @if (isset($specs['others']) && $specs['others'])
                                    <tr>
                                        <td class="spec-label">Lainnya</td>
                                        <td>{{ $specs['others'] }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Right: Rent Buttons -->
                    <div>
                        <!-- Price -->
                        <div class="price-section">
                            @if ($laptop->harga_asli)
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-sm text-gray-600">Harga Asli:</span>
                                    <span class="price-original">Rp
                                        {{ number_format($laptop->harga_asli, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex items-baseline gap-2">
                                <span class="price-main font-bold">Rp
                                    {{ number_format($laptop->price_per_day, 0, ',', '.') }}</span>
                                <span class="text-sm text-gray-600">/ hari</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Stok -->
                        <div class="mb-6">
                            <span class="text-gray-600">Stok:</span>
                            <span class="{{ $laptop->stock > 0 ? 'text-green-700' : 'text-red-600' }} font-semibold">
                                {{ $laptop->stock > 0 ? $laptop->stock . ' unit tersedia' : 'Habis' }}
                            </span>
                        </div>

                        <!-- Buttons -->
                        <div class="space-y-2 mb-6">
                            @if (Auth::check())
                                @if ($laptop->stock > 0)
                                    <button onclick="openTransactionModal()" class="btn-amazon">
                                        <i class="bi bi-cart-plus"></i> Sewa Sekarang
                                    </button>
                                @else
                                    <button class="btn-amazon opacity-50 cursor-not-allowed" disabled>
                                        <i class="bi bi-cart-x"></i> Stok Habis
                                    </button>
                                    <div class="text-center">
                                        <button onclick="showStockNotification()"
                                            class="text-blue-600 text-sm hover:underline">
                                            Beri tahu saya ketika stok tersedia
                                        </button>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn-amazon block text-center">
                                    Sewa Sekarang
                                </a>
                            @endif

                            <a href="https://wa.me/6281414227621?text=Saya%20ingin%20menyewa%20{{ urlencode($laptop->name) }}"
                                target="_blank" class="btn-secondary block text-center">
                                <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                            </a>
                        </div>

                        <!-- Additional Info -->
                        <div class="info-box">
                            <h3 class="font-semibold mb-3">Informasi Penyewaan</h3>
                            <div class="feature-item">
                                <i class="bi bi-check-circle feature-icon"></i>
                                <span>Laptop dijamin berkualitas</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle feature-icon"></i>
                                <span>Proses cepat & mudah</span>
                            </div>
                            <div class="feature-item">
                                <i class="bi bi-check-circle feature-icon"></i>
                                <span>Dukungan teknis 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews - DITAMBAHKAN BALASAN ADMIN -->
        <div class="mt-8 border-t pt-8">
            <h2 class="text-2xl font-semibold mb-4">Ulasan Pelanggan</h2>

            @if ($averageRating)
                <div class="flex items-center gap-4 mb-6">
                    <div>
                        <div class="text-4xl font-bold">{{ number_format($averageRating, 1) }}</div>
                        <div class="star-rating text-lg">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $averageRating >= $i ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <div class="text-sm text-gray-600">{{ $reviews->total() }} rating</div>
                    </div>
                </div>
            @endif

            @forelse($reviews as $rev)
                <div class="review-card">
                    <div class="review-header">
                        <!-- Avatar -->
                        <div class="review-avatar">
                            @if (Auth::user()->foto)
                                <img src="{{ asset('uploads/' . Auth::user()->foto) }}" alt="Foto Profil"
                                    class="rounded-circle border border-2 border-white shadow-sm"
                                    style="width: 42px; height: 42px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true"
                                    alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm"
                                    style="width: 42px; height: 42px; object-fit: cover;">
                            @endif
                        </div>

                        <!-- Review Info -->
                        <div class="review-info">
                            <div class="reviewer-name">{{ $rev->user->name ?? 'Anonim' }}</div>
                            <div class="review-meta">
                                {{ $rev->created_at->format('d M Y') }} •
                                Sewa {{ $rev->durasi }} {{ $rev->durasi_type }}
                            </div>
                            <div class="star-rating text-sm">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $rev->rating >= $i ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <!-- Komentar User -->
                    <div class="review-comment">
                        {{ $rev->komentar }}
                    </div>

                    <!-- Balasan Admin - DITAMBAHKAN -->
                    @if ($rev->admin_reply_rating)
                        <div class="admin-reply">
                            <div class="admin-reply-header">
                                <span class="admin-badge">Balasan Admin</span>
                            </div>
                            <div class="admin-reply-content">
                                {{ $rev->admin_reply_rating }}
                            </div>
                            <div class="admin-reply-time">
                                Dibalas pada {{ $rev->updated_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8">
                    <div class="text-gray-400 mb-2">
                        <i class="bi bi-chat-quote" style="font-size: 3rem;"></i>
                    </div>
                    <p class="text-gray-600">Belum ada ulasan untuk produk ini.</p>
                </div>
            @endforelse

            <div class="mt-6">
                {{ $reviews->links() }}
            </div>
        </div>

        <!-- Related Products -->
        @if ($relatedLaptops->count() > 0)
            <div class="mt-12 border-t pt-8">
                <h2 class="text-2xl font-semibold mb-6">Produk Terkait</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($relatedLaptops as $item)
                        @php
                            // FIXED: Karena photo_path sudah array (dari casting), tidak perlu json_decode
                            $relatedPhotos = $item->photo_path ?? [];
                            $firstPhoto =
                                count($relatedPhotos) > 0
                                    ? asset('uploads/' . $relatedPhotos[0])
                                    : asset('images/default-laptop.jpg');
                        @endphp
                        <a href="{{ route('laptops.show', $item->id) }}"
                            class="block border rounded p-3 hover:shadow-lg transition"
                            aria-label="Lihat detail {{ $item->name }}">
                            <img src="{{ $firstPhoto }}" class="w-full h-40 object-contain mb-2"
                                alt="{{ $item->name }}" loading="lazy">
                            <h3 class="text-sm font-semibold line-clamp-2 mb-1">{{ $item->name }}</h3>
                            <p class="text-red-700 font-bold">Rp
                                {{ number_format($item->price_per_day, 0, ',', '.') }}/hari</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Modal Gallery - IMPROVED dengan thumbnail di kanan -->
    <div class="modal-amazon" id="photoModal">
        <div class="modal-content-amazon">
            <button class="modal-close" onclick="closeModal()" aria-label="Close modal">&times;</button>

            <div class="modal-gallery-container">
                <!-- Main content di kiri -->
                <div class="modal-main-content">
                    <!-- Nama Laptop dan Navigasi Foto -->
                    <div class="modal-header">
                        <h3 class="modal-laptop-name">{{ $laptop->name }}</h3>
                        <div class="modal-counter">
                            <span id="modalCurrentIndex">1</span> / <span
                                id="modalTotalCount">{{ count($mainPhotos) }}</span>
                        </div>
                    </div>

                    <div class="modal-nav prev" onclick="navigateModal(-1)" aria-label="Previous image">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                    <div class="modal-nav next" onclick="navigateModal(1)" aria-label="Next image">
                        <i class="bi bi-chevron-right"></i>
                    </div>

                    <!-- Image Gallery -->
                    <div class="modal-main-image-container">
                        <img src="" id="modalMainImage" alt="Large view of {{ $laptop->name }}">
                    </div>
                </div>

                <!-- Thumbnails di kanan -->
                <div class="modal-thumbnails-right">
                    <div class="modal-thumbnails-header">
                        <h4>Gambar Lainnya</h4>
                    </div>
                    <div class="modal-thumbnails-list">
                        @foreach ($mainPhotos as $index => $photo)
                            <div class="modal-thumbnail-right {{ $index === 0 ? 'active' : '' }}"
                                onclick="changeModalImage({{ $index }})" id="modalThumb{{ $index }}"
                                aria-label="View image {{ $index + 1 }}">
                                <img src="{{ asset('uploads/' . $photo) }}" alt="Thumbnail {{ $index + 1 }}">
                                <div class="thumbnail-overlay">
                                    <span>{{ $index + 1 }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Modal - IMPROVED -->
    <div id="transactionModal" class="modal-amazon">
        <div class="transaction-modal">
            <div class="transaction-header">
                <h2 class="text-xl font-bold text-white">Form Penyewaan</h2>
                <p class="text-sm mt-1 opacity-90 text-white">{{ $laptop->name }}</p>
            </div>

            <form id="transactionForm" action="{{ route('transactions.store') }}" method="POST"
                enctype="multipart/form-data" class="transaction-body">
                @csrf
                <input type="hidden" name="laptop_id" value="{{ $laptop->id }}">

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" required class="form-input"
                        placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="hp" id="hpInput" required maxlength="12"
                        placeholder="081234567890" class="form-input">
                    <div id="hpError" class="error-message">Nomor HP harus dimulai 08 dan maksimal 12 digit</div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Jumlah Laptop</label>
                        <input type="number" name="jumlah" id="jumlahLaptop" min="1"
                            max="{{ $laptop->stock }}" value="1" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" id="tglMulai" required class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Durasi</label>
                    <div class="flex gap-2">
                        <input type="number" name="durasi" id="durasi" min="1" value="1" required
                            class="form-input">
                        <select name="durasi_type" id="durasiType" class="form-input">
                            <option value="harian">Hari</option>
                            <option value="mingguan">Minggu</option>
                            <option value="bulanan">Bulan</option>
                        </select>
                    </div>
                </div>

                <div class="price-summary">
                    <div class="price-row">
                        <span>Harga/hari:</span>
                        <span id="hargaSewa">Rp {{ number_format($laptop->price_per_day, 0, ',', '.') }}</span>
                    </div>
                    <div class="price-row">
                        <span>Jumlah:</span>
                        <span id="jumlahDisplay">1 unit</span>
                    </div>
                    <div class="price-row">
                        <span>Durasi:</span>
                        <span id="durasiDisplay">1 hari</span>
                    </div>
                    <div class="price-row total">
                        <span>Total:</span>
                        <span id="totalBiaya">Rp {{ number_format($laptop->price_per_day, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Upload KTP</label>
                    <div class="file-upload">
                        <input type="file" name="ktp" id="ktpUpload" accept=".jpg,.jpeg,.png" required>
                        <div class="file-upload-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <p class="text-sm">Klik untuk upload foto KTP</p>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>
                    <img id="ktpPreview" class="hidden w-full h-32 object-cover rounded mt-2 border"
                        alt="Preview KTP">
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="catatan" rows="3" class="form-input" placeholder="Tambahkan catatan khusus jika ada"></textarea>
                </div>
            </form>

            <div class="transaction-footer">
                <button type="button" onclick="closeTransactionModal()" class="btn-cancel">Batal</button>
                <button type="submit" form="transactionForm" class="btn-submit">
                    <i class="bi bi-cart-check mr-2"></i>Kirim Pesanan
                </button>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        const photos = @json($mainPhotos);
        let currentIndex = 0;

        // Zoom functionality
        const imageContainer = document.getElementById('imageContainer');
        const mainImage = document.getElementById('mainImage');
        const zoomLens = document.getElementById('zoomLens');
        const zoomResult = document.getElementById('zoomResult');
        const zoomImage = document.getElementById('zoomImage');

        function initZoom() {
            if (imageContainer && mainImage && zoomResult && zoomImage) {
                // Pastikan zoom result visible saat hover
                imageContainer.addEventListener('mouseenter', () => {
                    zoomLens.style.display = 'block';
                    zoomResult.style.display = 'block';
                });

                imageContainer.addEventListener('mouseleave', () => {
                    zoomLens.style.display = 'none';
                    zoomResult.style.display = 'none';
                });

                imageContainer.addEventListener('mousemove', (e) => {
                    const containerRect = imageContainer.getBoundingClientRect();
                    const x = e.clientX - containerRect.left;
                    const y = e.clientY - containerRect.top;

                    // Ukuran lens
                    const lensWidth = 100;
                    const lensHeight = 100;

                    // Posisi lens (tengah di cursor)
                    let lensX = x - lensWidth / 2;
                    let lensY = y - lensHeight / 2;

                    // Batasi lens agar tidak keluar dari gambar
                    if (lensX < 0) lensX = 0;
                    if (lensY < 0) lensY = 0;
                    if (lensX > containerRect.width - lensWidth) lensX = containerRect.width - lensWidth;
                    if (lensY > containerRect.height - lensHeight) lensY = containerRect.height - lensHeight;

                    // Set posisi lens
                    zoomLens.style.left = lensX + 'px';
                    zoomLens.style.top = lensY + 'px';

                    // Hitung zoom (2x magnification)
                    const zoomLevel = 2;
                    const zoomX = (lensX / containerRect.width) * (zoomImage.naturalWidth * zoomLevel - zoomResult
                        .offsetWidth);
                    const zoomY = (lensY / containerRect.height) * (zoomImage.naturalHeight * zoomLevel - zoomResult
                        .offsetHeight);

                    zoomImage.style.width = (zoomImage.naturalWidth * zoomLevel) + 'px';
                    zoomImage.style.height = (zoomImage.naturalHeight * zoomLevel) + 'px';
                    zoomImage.style.left = -zoomX + 'px';
                    zoomImage.style.top = -zoomY + 'px';
                });

                // Klik gambar untuk buka modal
                imageContainer.addEventListener('click', openModal);
            }
        }

        // Change main image
        function changeMainImage(index) {
            currentIndex = index;
            const newSrc = `{{ asset('uploads') }}/${photos[index]}`;

            // Update main image
            mainImage.src = newSrc;

            // Update zoom image dan tunggu sampai dimuat
            zoomImage.onload = function() {
                initZoom();
            };
            zoomImage.src = newSrc;

            // Update thumbnail active state
            document.querySelectorAll('.thumbnail-item').forEach((thumb, i) => {
                thumb.classList.toggle('active', i === index);
            });
        }

        // Modal functions
        function openModal() {
            const modal = document.getElementById('photoModal');
            const modalImg = document.getElementById('modalMainImage');
            modalImg.src = mainImage.src;
            modal.style.display = 'flex';

            updateModalCounter();

            document.querySelectorAll('.modal-thumbnail-right').forEach((thumb, i) => {
                thumb.classList.toggle('active', i === currentIndex);
            });
        }

        function closeModal() {
            document.getElementById('photoModal').style.display = 'none';
        }

        function changeModalImage(index) {
            currentIndex = index;
            const modalImg = document.getElementById('modalMainImage');
            modalImg.src = `{{ asset('uploads') }}/${photos[index]}`;

            updateModalCounter();

            document.querySelectorAll('.modal-thumbnail-right').forEach((thumb, i) => {
                thumb.classList.toggle('active', i === index);
            });
        }

        // Navigate modal images
        function navigateModal(direction) {
            currentIndex = (currentIndex + direction + photos.length) % photos.length;
            changeModalImage(currentIndex);
        }

        // Update modal counter
        function updateModalCounter() {
            const currentIndexElement = document.getElementById('modalCurrentIndex');
            const totalCountElement = document.getElementById('modalTotalCount');

            if (currentIndexElement) {
                currentIndexElement.textContent = currentIndex + 1;
            }
            if (totalCountElement) {
                totalCountElement.textContent = photos.length;
            }
        }

        // Transaction modal
        function openTransactionModal() {
            document.getElementById('transactionModal').style.display = 'flex';

            // Reset form ketika modal dibuka
            document.getElementById('transactionForm').reset();
            calculateTotal();

            // Sembunyikan preview KTP
            document.getElementById('ktpPreview').classList.add('hidden');

            // Set tanggal minimal ke hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tglMulai').min = today;
        }

        function closeTransactionModal() {
            document.getElementById('transactionModal').style.display = 'none';
        }

        // Close modals on outside click
        document.getElementById('photoModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'photoModal') closeModal();
        });

        document.getElementById('transactionModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'transactionModal') closeTransactionModal();
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            const photoModal = document.getElementById('photoModal');
            const transModal = document.getElementById('transactionModal');

            if (e.key === 'Escape') {
                if (photoModal.style.display === 'flex') closeModal();
                if (transModal.style.display === 'flex') closeTransactionModal();
            }

            if (photoModal.style.display === 'flex') {
                if (e.key === 'ArrowRight') {
                    navigateModal(1);
                }
                if (e.key === 'ArrowLeft') {
                    navigateModal(-1);
                }
            }
        });

        // Initialize zoom on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Tunggu sampai semua gambar dimuat
            if (mainImage && mainImage.complete && zoomImage && zoomImage.complete) {
                initZoom();
            } else {
                if (mainImage) mainImage.addEventListener('load', initZoom);
                if (zoomImage) zoomImage.addEventListener('load', initZoom);
            }

            // Set tanggal minimal untuk form
            const today = new Date().toISOString().split('T')[0];
            const tglMulaiInput = document.getElementById('tglMulai');
            if (tglMulaiInput) {
                tglMulaiInput.min = today;
            }
        });

        // HP validation
        const hpInput = document.getElementById('hpInput');
        const hpError = document.getElementById('hpError');

        hpInput?.addEventListener('input', () => {
            const value = hpInput.value;
            if (value.length > 0 && (!value.startsWith('08') || value.length > 12)) {
                hpError.style.display = 'block';
                hpInput.classList.add('error');
            } else {
                hpError.style.display = 'none';
                hpInput.classList.remove('error');
            }
        });

        // KTP preview
        const ktpUpload = document.getElementById('ktpUpload');
        const ktpPreview = document.getElementById('ktpPreview');

        ktpUpload?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB');
                    e.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    ktpPreview.src = e.target.result;
                    ktpPreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Calculate total price
        const jumlahLaptop = document.getElementById('jumlahLaptop');
        const durasi = document.getElementById('durasi');
        const durasiType = document.getElementById('durasiType');
        const totalBiaya = document.getElementById('totalBiaya');
        const jumlahDisplay = document.getElementById('jumlahDisplay');
        const durasiDisplay = document.getElementById('durasiDisplay');
        const pricePerDay = {{ $laptop->price_per_day }};

        function calculateTotal() {
            const qty = parseInt(jumlahLaptop?.value || 1);
            const dur = parseInt(durasi?.value || 1);
            const type = durasiType?.value || 'harian';

            let multiplier = 1;
            let displayText = `${dur} hari`;

            if (type === 'mingguan') {
                multiplier = 7;
                displayText = `${dur} minggu`;
            }
            if (type === 'bulanan') {
                multiplier = 30;
                displayText = `${dur} bulan`;
            }

            const total = pricePerDay * qty * dur * multiplier;

            if (totalBiaya) {
                totalBiaya.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
            if (jumlahDisplay) {
                jumlahDisplay.textContent = `${qty} unit`;
            }
            if (durasiDisplay) {
                durasiDisplay.textContent = displayText;
            }
        }

        jumlahLaptop?.addEventListener('input', calculateTotal);
        durasi?.addEventListener('input', calculateTotal);
        durasiType?.addEventListener('change', calculateTotal);

        // Form submission with loading
        document.getElementById('transactionForm')?.addEventListener('submit', function(e) {
            // Validasi tambahan sebelum submit
            const hpValue = document.getElementById('hpInput').value;
            if (hpValue && (!hpValue.startsWith('08') || hpValue.length > 12)) {
                e.preventDefault();
                alert('Mohon perbaiki nomor HP sebelum mengirim form');
                return;
            }

            // Show loading
            document.getElementById('loadingOverlay').style.display = 'flex';
        });

        // Error handling untuk gambar
        mainImage?.addEventListener('error', function() {
            this.src = "{{ asset('images/default-laptop.jpg') }}";
        });

        zoomImage?.addEventListener('error', function() {
            this.src = "{{ asset('images/default-laptop.jpg') }}";
        });

        // Stock notification
        function showStockNotification() {
            alert('Fitur notifikasi stok akan segera tersedia!');
            // Implementasi notifikasi stok bisa ditambahkan di sini
        }

        calculateTotal();
    </script>

</body>

</html>
