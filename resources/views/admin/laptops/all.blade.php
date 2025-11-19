<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Semua Laptop | SEWAQU</title>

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

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: #333;
        }

        .card-custom {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .filter-box input,
        .filter-box select {
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .filter-box {
                flex-direction: column !important;
                gap: 0.75rem;
            }

            .filter-box input,
            .filter-box select,
            .filter-box button {
                width: 100% !important;
            }

            .back-btn {
                font-size: 1rem !important;
                padding: 0.5rem 1rem !important;
            }
        }

        /* Style untuk pagination */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin: 2rem 0;
        }

        .pagination li {
            margin: 0 0.25rem;
        }

        .pagination li a,
        .pagination li span {
            display: inline-block;
            padding: 0.5rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            color: #374151;
            text-decoration: none;
            transition: all 0.2s;
        }

        .pagination li a:hover {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .pagination li.active span {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .pagination li.disabled span {
            color: #9ca3af;
            background-color: #f3f4f6;
            border-color: #d1d5db;
        }
    </style>
</head>

<body>

    <!-- Tombol Kembali -->
    <div class="p-6">
        <a href="{{ url('/#sewa') }}"
            class="back-btn inline-block bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
            ← Kembali
        </a>
    </div>

    <div class="container mx-auto px-6 pb-12">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-900">Semua Laptop</h2>

        <!-- 🔍 Form Pencarian & Filter -->
        <form action="{{ route('laptops.all') }}" method="GET"
            class="filter-box mb-8 flex flex-wrap md:flex-nowrap gap-3 justify-center items-center">

            <!-- Kolom Pencarian -->
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama laptop..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <!-- Filter Brand -->
            <select name="brand"
                class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-1/4 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                        {{ ucfirst($brand) }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Harga -->
            <div class="flex gap-2 w-full md:w-1/4">
                <input type="number" name="min_price" value="{{ request('min_price') }}"
                    placeholder="Harga min"
                    class="border border-gray-300 rounded-lg px-4 py-2 w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <input type="number" name="max_price" value="{{ request('max_price') }}"
                    placeholder="Harga max"
                    class="border border-gray-300 rounded-lg px-4 py-2 w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Tombol Filter -->
            <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="bi bi-funnel-fill me-1"></i> Filter
            </button>
        </form>

        <!-- Grid Laptop -->
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($laptops as $laptop)
                @php
                    // Perbaikan: Cek tipe data photo_path
                    if (is_array($laptop->photo_path)) {
                        $photos = $laptop->photo_path;
                    } else if (is_string($laptop->photo_path)) {
                        $photos = json_decode($laptop->photo_path, true) ?? [];
                    } else {
                        $photos = [];
                    }
                    
                    $firstPhoto = count($photos) > 0 ? asset('uploads/' . $photos[0]) : asset('images/default-laptop.jpg');
                @endphp

                <div onclick="window.location='{{ route('laptops.show', $laptop->id) }}';"
                    class="group relative bg-white rounded-2xl shadow-md border-2 border-transparent transform transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-orange-600 cursor-pointer hover:scale-[1.02]">

                    <!-- Gambar -->
                    <div class="w-full aspect-[4/3] overflow-hidden rounded-t-2xl">
                        <img src="{{ $firstPhoto }}"
                            alt="{{ $laptop->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105" 
                            onerror="this.src='{{ asset('images/default-laptop.jpg') }}'" />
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
                <p class="text-gray-700 col-span-4 text-center">Belum ada laptop tersedia.</p>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        @if($laptops instanceof \Illuminate\Pagination\LengthAwarePaginator && $laptops->hasPages())
            <div class="mt-8">
                {{ $laptops->links() }}
            </div>
        @endif
    </div>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>