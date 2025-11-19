<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Penilaian - SEWAQU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
        }
        
        .review-card {
            transition: all 0.2s ease;
            background: #ffffff;
        }
        
        .review-card:hover {
            background: #fafafa;
        }
        
        .star-rating {
            display: inline-flex;
        }
        
        .filter-btn {
            transition: all 0.2s ease;
        }
        
        .filter-btn.active {
            background: #000000;
            color: #ffffff;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.4s ease;
        }
    </style>
</head>
<body class="text-gray-900 bg-white">

    <!-- Header -->
    <div class="border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/#sewa') }}" 
                       class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
                <h1 class="text-xl font-medium">Ulasan Pelanggan</h1>
                <div class="w-6"></div>
            </div>
        </div>
    </div>

    <section class="max-w-4xl mx-auto my-8 px-4">
        <!-- Stats Summary -->
        <div class="flex items-center justify-between mb-8 fade-in">
            <div class="text-center">
                <div class="text-3xl font-light text-gray-900 mb-1">{{ number_format($average, 1) }}</div>
                <div class="flex justify-center text-amber-500 text-sm mb-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $average >= $i ? '-fill' : ($average >= $i-0.5 ? '-half' : '') }}"></i>
                    @endfor
                </div>
                <div class="text-gray-500 text-sm">{{ $totalReviews ?? $reviews->total() }} ulasan</div>
            </div>
            
            <div class="w-px h-12 bg-gray-200"></div>
            
            <div class="space-y-2">
                @for($i = 5; $i >= 1; $i--)
                    @php
                        $count = $counts[$i] ?? 0;
                        $percentage = ($totalReviews ?? $reviews->total()) > 0 ? ($count / ($totalReviews ?? $reviews->total())) * 100 : 0;
                    @endphp
                    <div class="flex items-center gap-3 text-sm">
                        <div class="flex items-center gap-1 w-12">
                            <span class="text-amber-500">{{ $i }}</span>
                            <i class="bi bi-star-fill text-amber-500 text-xs"></i>
                        </div>
                        <div class="w-24 bg-gray-100 rounded-full h-1">
                            <div class="bg-amber-400 h-1 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-gray-500 w-8">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6 fade-in">
            <a href="{{ route('reviews.index') }}"
               class="filter-btn px-4 py-2 rounded-lg text-sm transition-all duration-200 {{ !request('bintang') ? 'active' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua
            </a>
            @for($i = 5; $i >= 1; $i--)
                <a href="{{ route('reviews.index', ['bintang' => $i]) }}"
                   class="filter-btn px-4 py-2 rounded-lg text-sm transition-all duration-200 {{ request('bintang') == $i ? 'active' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $i }} Bintang
                </a>
            @endfor
        </div>

        <!-- Reviews List -->
        <div class="space-y-4">
            @forelse($reviews as $rev)
                <div class="review-card p-6 rounded-lg border border-gray-200 fade-in">
                    <div class="flex items-start gap-4">
                        <!-- User Avatar -->
                        <div class="flex-shrink-0">
                            @if ($rev->user && $rev->user->foto)
                                <img src="{{ asset('uploads/' . $rev->user->foto) }}" 
                                     class="w-10 h-10 rounded-full object-cover" 
                                     alt="{{ $rev->user->name }}"
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iMjAiIGZpbGw9IiNGM0Y0RjYiLz4KPHBhdGggZD0iTTIwIDI0QzIzLjMxMzcgMjQgMjYgMjEuMzEzNyAyNiAxOEMyNiAxNC42ODYzIDIzLjMxMzcgMTIgMjAgMTJDMTYuNjg2MyAxMiAxNCAxNC42ODYzIDE0IDE4QzE0IDIxLjMxMzcgMTYuNjg2MyAyNCAyMCAyNFoiIGZpbGw9IiM5Q0FEQjUiLz4KPHBhdGggZD0iTTI5LjMzMzMgMzJDMjkuMzMzMyAyOC4zMTgzIDI1LjI0MTcgMjYgMjAgMjZDMTQuNzU4MyAyNiAxMC42NjY3IDI4LjMxODMgMTAuNjY2NyAzMlYzMy4zMzMzQzEwLjY2NjcgMzQuODA1NyAxMS44NjEgMzYgMTMuMzMzMyAzNkgyNi42NjY3QzI4LjEzOSAzNiAyOS4zMzMzIDM0LjgwNTcgMjkuMzMzMyAzMy4zMzMzVjMyWiIgZmlsbD0iIzlDQURCNSIvPgo8L3N2Zz4='">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i class="bi bi-person text-gray-500"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Review Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $rev->user->name ?? 'Anonim' }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex text-amber-500 text-sm">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $rev->rating >= $i ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-gray-500">
                                            {{ $rev->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                                
                                @if($rev->laptop)
                                    <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                        {{ $rev->laptop->brand ?? 'Laptop' }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-3">
                                @if($rev->laptop)
                                    <div class="flex items-center gap-1">
                                        <span>Varian:</span>
                                        <span class="font-medium">{{ $rev->laptop->name ?? '-' }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center gap-1">
                                    <span>Lama Sewa:</span>
                                    <span class="font-medium">{{ $rev->durasi }} {{ $rev->durasi_type }}</span>
                                </div>
                            </div>

                            <p class="text-gray-700 text-sm leading-relaxed">
                                {{ $rev->komentar }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 fade-in">
                    <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-chat-square-text text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Ulasan</h3>
                    <p class="text-gray-600 mb-6 text-sm">Jadilah yang pertama memberikan ulasan</p>
                    <a href="{{ url('/#sewa') }}" 
                       class="inline-flex items-center gap-2 bg-gray-900 text-white px-4 py-2.5 rounded-lg font-medium hover:bg-gray-800 transition-colors">
                        <i class="bi bi-bag-check"></i>
                        Sewa Sekarang
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($reviews->hasPages())
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex justify-center">
                    <div class="flex gap-1">
                        {{ $reviews->links('vendor.pagination.simple-tailwind') }}
                    </div>
                </div>
            </div>
        @endif
    </section>

    <script>
        // Simple fade in animation
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.fade-in');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>