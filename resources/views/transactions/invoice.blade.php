<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Awal #{{ $transaction->id }} - SEWAQU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            padding: 20px;
        }
        
        .invoice-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        
        .invoice-header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 30px 40px;
        }
        
        .invoice-body {
            padding: 30px 40px;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 12px;
        }
        
        .table-row {
            transition: background-color 0.2s ease;
        }
        
        .table-row:hover {
            background-color: #f8fafc;
        }
        
        .total-section {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            border: 1px solid #e2e8f0;
        }
        
        .progress-bar {
            height: 4px;
            border-radius: 2px;
            overflow: hidden;
            background: #e5e7eb;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            
            .invoice-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                border: none !important;
            }
            
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    @php
        use Carbon\Carbon;

        $start = Carbon::parse($transaction->tgl_mulai);
        $end = Carbon::parse($transaction->tgl_selesai);
        $now = Carbon::now();
        
        // Hitung progress waktu sewa
        $totalDays = $start->diffInDays($end);
        $passedDays = $start->diffInDays($now);
        $remainingDays = $end->diffInDays($now);
        
        $progressPercentage = min(100, max(0, ($passedDays / $totalDays) * 100));
        
        // Status berdasarkan tanggal
        $isUpcoming = $now->lt($start);
        $isActive = $now->gte($start) && $now->lte($end);
        $isCompleted = $now->gt($end);
        
        // Tentukan status color berdasarkan status transaksi
        $statusConfig = [
            'pending' => ['color' => 'yellow', 'icon' => 'bi-clock', 'text' => 'Menunggu Persetujuan'],
            'approved' => ['color' => 'blue', 'icon' => 'bi-check-circle', 'text' => 'Disetujui - Menunggu Pembayaran'],
            'proses_sewa' => ['color' => 'green', 'icon' => 'bi-laptop', 'text' => 'Sedang Berjalan'],
            'menunggu_pengembalian' => ['color' => 'purple', 'icon' => 'bi-arrow-left-right', 'text' => 'Menunggu Pengembalian'],
            'pengembalian_diterima' => ['color' => 'green', 'icon' => 'bi-check-lg', 'text' => 'Pengembalian Diterima'],
            'terkena_denda' => ['color' => 'red', 'icon' => 'bi-exclamation-triangle', 'text' => 'Terkena Denda'],
            'selesai' => ['color' => 'gray', 'icon' => 'bi-archive', 'text' => 'Selesai']
        ];
        
        $config = $statusConfig[$transaction->status] ?? $statusConfig['pending'];
        
        // Hitung durasi dalam bulan dan hari
        $months = floor($totalDays / 30);
        $days = $totalDays % 30;
    @endphp

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-receipt text-xl text-gray-700"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">SEWAQU</h1>
                            <p class="text-gray-500 text-sm">Invoice Penyewaan Awal</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-gray-500 text-sm">
                        <p class="flex items-center gap-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>Jl. Padasuka Bandung, Jawa Barat</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="bi bi-telephone"></i>
                            <span>(+62) 81414227621</span>
                        </p>
                    </div>
                </div>
                
                <div class="text-right">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <h2 class="text-lg font-bold text-gray-900 mb-1">INVOICE AWAL</h2>
                        <p class="text-gray-600 text-sm"><strong>No:</strong> INV-{{ $transaction->id }}-A</p>
                        <p class="text-gray-600 text-sm"><strong>Tanggal:</strong> {{ $start->format('d M Y') }}</p>
                    </div>
                    
                    <div class="mt-2 status-badge bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-700 border border-{{ $config['color'] }}-200">
                        <i class="bi {{ $config['icon'] }}"></i>
                        {{ $config['text'] }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="invoice-body">
            <!-- Customer & Transaction Info -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Customer Info -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-person-badge text-gray-600"></i>
                        Data Penyewa
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nama Lengkap</span>
                            <span class="font-medium text-gray-900">{{ $transaction->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nomor HP</span>
                            <span class="font-medium text-gray-900">{{ $transaction->hp }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status</span>
                            <span class="font-medium text-{{ $config['color'] }}-600 capitalize">
                                {{ str_replace('_', ' ', $transaction->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center gap-2">
                        <i class="bi bi-calendar-event text-gray-600"></i>
                        Detail Penyewaan
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Laptop</span>
                            <span class="font-medium text-gray-900">{{ $transaction->laptop->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Mulai</span>
                            <span class="font-medium text-gray-900">{{ $start->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Selesai</span>
                            <span class="font-medium text-gray-900">{{ $end->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Durasi Total</span>
                            <span class="font-medium text-gray-900">
                                @if ($months > 0)
                                    {{ $months }} bulan
                                @endif
                                @if ($days > 0)
                                    {{ $days }} hari
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="mb-8">
                <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-list-check text-gray-600"></i>
                    Status Transaksi
                </h3>
                
                <div class="flex items-center justify-between relative">
                    <!-- Step 1: Menunggu Persetujuan -->
                    <div class="flex flex-col items-center text-center z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center 
                            {{ ($transaction->status === 'pending') ? 'bg-yellow-500 text-white' : 
                               (in_array($transaction->status, ['approved', 'proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai']) ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600') }}">
                            <i class="bi {{ ($transaction->status === 'pending') ? 'bi-clock' : 'bi-check' }} text-sm"></i>
                        </div>
                        <span class="text-xs mt-2 font-medium {{ (in_array($transaction->status, ['pending', 'approved', 'proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai'])) ? 'text-gray-900' : 'text-gray-500' }}">
                            Menunggu<br>Persetujuan
                        </span>
                    </div>
                    
                    <!-- Step 2: Pembayaran & Pengambilan -->
                    <div class="flex flex-col items-center text-center z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center 
                            {{ ($transaction->status === 'approved') ? 'bg-blue-500 text-white' : 
                               (in_array($transaction->status, ['proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai']) ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600') }}">
                            <i class="bi {{ ($transaction->status === 'approved') ? 'bi-cash-coin' : 'bi-check' }} text-sm"></i>
                        </div>
                        <span class="text-xs mt-2 font-medium {{ (in_array($transaction->status, ['approved', 'proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai'])) ? 'text-gray-900' : 'text-gray-500' }}">
                            Bayar & Ambil<br>Laptop
                        </span>
                    </div>
                    
                    <!-- Step 3: Masa Sewa -->
                    <div class="flex flex-col items-center text-center z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center 
                            {{ ($transaction->status === 'proses_sewa') ? 'bg-indigo-500 text-white' : 
                               (in_array($transaction->status, ['menunggu_pengembalian', 'pengembalian_diterima', 'selesai']) ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600') }}">
                            <i class="bi {{ ($transaction->status === 'proses_sewa') ? 'bi-laptop' : 'bi-check' }} text-sm"></i>
                        </div>
                        <span class="text-xs mt-2 font-medium {{ (in_array($transaction->status, ['proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai'])) ? 'text-gray-900' : 'text-gray-500' }}">
                            Masa Sewa<br>Berjalan
                        </span>
                    </div>
                    
                    <!-- Step 4: Selesai -->
                    <div class="flex flex-col items-center text-center z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center 
                            {{ ($transaction->status === 'selesai') ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600' }}">
                            <i class="bi {{ ($transaction->status === 'selesai') ? 'bi-check' : 'bi-flag' }} text-sm"></i>
                        </div>
                        <span class="text-xs mt-2 font-medium {{ ($transaction->status === 'selesai') ? 'text-gray-900' : 'text-gray-500' }}">
                            Transaksi<br>Selesai
                        </span>
                    </div>
                    
                    <!-- Connecting Lines -->
                    <div class="absolute top-4 left-8 right-8 h-0.5 bg-gray-300 -z-10">
                        <div class="h-0.5 bg-green-500 transition-all duration-500"
                             style="width: {{ 
                                 ($transaction->status === 'pending') ? '0%' : 
                                 (($transaction->status === 'approved') ? '33%' : 
                                 (($transaction->status === 'proses_sewa') ? '66%' : 
                                 '100%')) 
                             }}"></div>
                    </div>
                </div>
            </div>

            <!-- Progress Bar (jika sedang berjalan) -->
            @if ($isActive && $transaction->status === 'proses_sewa')
            <div class="mb-8">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-gray-700">Progress Sewa</span>
                    <span class="text-sm font-medium text-gray-700">{{ round($progressPercentage) }}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill bg-green-500" style="width: {{ $progressPercentage }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Mulai: {{ $start->format('d M') }}</span>
                    <span>{{ $passedDays }} hari berlalu</span>
                    <span>{{ $remainingDays }} hari tersisa</span>
                    <span>Selesai: {{ $end->format('d M') }}</span>
                </div>
            </div>
            @endif

            <!-- Invoice Table -->
            <div class="mb-8">
                <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-receipt text-gray-600"></i>
                    Rincian Biaya
                </h3>
                
                <div class="overflow-hidden rounded-lg border border-gray-200">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-left py-3 px-4 font-medium text-gray-700 text-sm">Deskripsi</th>
                                <th class="text-center py-3 px-4 font-medium text-gray-700 text-sm">Durasi</th>
                                <th class="text-center py-3 px-4 font-medium text-gray-700 text-sm">Qty</th>
                                <th class="text-center py-3 px-4 font-medium text-gray-700 text-sm">Harga / Hari</th>
                                <th class="text-right py-3 px-4 font-medium text-gray-700 text-sm">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Main Item -->
                            <tr class="table-row border-b border-gray-200">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center">
                                            <i class="bi bi-laptop text-gray-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 text-sm">{{ $transaction->laptop->name }}</p>
                                            <p class="text-xs text-gray-500">Sewa laptop {{ $transaction->durasi_type }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center py-3 px-4">
                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-medium">
                                        {{ $transaction->durasi }} {{ $transaction->durasi_type }}
                                    </span>
                                </td>
                                <td class="text-center py-3 px-4 font-medium text-gray-900 text-sm">
                                    {{ $transaction->jumlah }} unit
                                </td>
                                <td class="text-center py-3 px-4 text-gray-600 text-sm">
                                    Rp {{ number_format($transaction->laptop->price_per_day, 0, ',', '.') }}
                                </td>
                                <td class="text-right py-3 px-4 font-medium text-gray-900 text-sm">
                                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Total Section -->
            <div class="total-section mb-8">
                <div class="flex justify-between items-center mb-2">
                    <p class="text-gray-600 text-sm">Subtotal</p>
                    <p class="text-gray-600 text-sm">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                </div>
                
                <!-- Informasi Pembayaran -->
                <div class="border-t border-gray-300 pt-3 mt-3">
                    <p class="text-sm text-gray-600 mb-2">Metode Pembayaran:</p>
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-6 h-6 bg-green-100 rounded flex items-center justify-center">
                            <i class="bi bi-cash-coin text-green-600 text-xs"></i>
                        </div>
                        <span class="font-medium text-gray-900 text-sm">Pembayaran di Tempat (Cash)</span>
                    </div>
                    
                    <p class="text-sm text-gray-600 mb-2">Status Pembayaran:</p>
                    <div class="flex items-center gap-2">
                        @if(in_array($transaction->status, ['approved', 'proses_sewa', 'menunggu_pengembalian', 'pengembalian_diterima', 'selesai']))
                            <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="bi bi-check text-white text-xs"></i>
                            </div>
                            <span class="font-medium text-green-600 text-sm">Sudah Dibayar</span>
                            <span class="text-xs text-gray-500 ml-2">
                                @if($transaction->status === 'approved')
                                    (Menunggu pengambilan laptop)
                                @elseif($transaction->status === 'proses_sewa')
                                    (Laptop sedang digunakan)
                                @else
                                    (Transaksi selesai)
                                @endif
                            </span>
                        @else
                            <div class="w-5 h-5 bg-yellow-500 rounded-full flex items-center justify-center">
                                <i class="bi bi-clock text-white text-xs"></i>
                            </div>
                            <span class="font-medium text-yellow-600 text-sm">Menunggu Persetujuan Admin</span>
                        @endif
                    </div>
                </div>
                
                <div class="border-t border-gray-300 my-3 pt-3">
                    <div class="flex justify-between items-center">
                        <p class="text-lg font-semibold text-gray-900">Total Pembayaran</p>
                        <p class="text-xl font-bold text-gray-900">
                            Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Notes & Additional Info -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                @if ($transaction->catatan)
                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                        <h3 class="text-base font-medium text-gray-900 mb-2 flex items-center gap-2">
                            <i class="bi bi-chat-left-text text-yellow-600"></i>
                            Catatan Penyewa
                        </h3>
                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ $transaction->catatan }}
                        </p>
                    </div>
                @endif

                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <h3 class="text-base font-medium text-gray-900 mb-2 flex items-center gap-2">
                        <i class="bi bi-info-circle text-blue-600"></i>
                        Informasi Penting
                    </h3>
                    <div class="space-y-2 text-xs text-gray-700">
                        @if($transaction->status === 'pending')
                        <p class="flex items-center gap-2">
                            <i class="bi bi-clock text-blue-500"></i>
                            <span>Menunggu persetujuan admin. Anda akan dihubungi via WhatsApp/Email.</span>
                        </p>
                        @endif
                        
                        @if(in_array($transaction->status, ['approved']))
                        <p class="flex items-center gap-2">
                            <i class="bi bi-cash-coin text-blue-500"></i>
                            <span>Transaksi disetujui. Silakan bayar di tempat dan ambil laptop.</span>
                        </p>
                        @endif
                        
                        @if(in_array($transaction->status, ['proses_sewa']))
                        <p class="flex items-center gap-2">
                            <i class="bi bi-laptop text-blue-500"></i>
                            <span>Laptop sedang Anda gunakan. Masa sewa berjalan.</span>
                        </p>
                        @endif
                        
                        <p class="flex items-center gap-2">
                            <i class="bi bi-calendar-check text-blue-500"></i>
                            <span>Ambil laptop sebelum: <strong>{{ $start->format('d M Y') }}</strong></span>
                        </p>
                        
                        <p class="flex items-center gap-2">
                            <i class="bi bi-arrow-return-left text-blue-500"></i>
                            <span>Kembalikan sebelum: <strong>{{ $end->format('d M Y') }}</strong></span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- KTP Preview -->
            @if ($transaction->ktp_path)
            <div class="mb-6">
                <h3 class="text-base font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-card-image text-gray-600"></i>
                    Dokumen KTP
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <img src="{{ asset('storage/' . $transaction->ktp_path) }}" 
                         alt="KTP Penyewa" 
                         class="max-w-xs mx-auto rounded border border-gray-300">
                    <p class="text-center text-sm text-gray-600 mt-2">
                        KTP telah diverifikasi dan disetujui
                    </p>
                </div>
            </div>
            @endif

            <!-- Footer -->
            <div class="text-center py-4 border-t border-gray-200">
                <p class="text-gray-600 text-sm mb-1">
                    Terima kasih telah memilih layanan rental laptop SEWAQU
                </p>
                <p class="text-xs text-gray-500">
                    Invoice ini sebagai bukti reservasi dan akan diperbarui setelah pengembalian • www.sewaqu.com
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="no-print bg-gray-50 border-t border-gray-200 p-4">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2 text-gray-500 text-sm">
                    <i class="bi bi-info-circle"></i>
                    <span>Invoice Awal #{{ $transaction->id }} • {{ $start->format('d M Y') }}</span>
                </div>
                
                <div class="flex gap-2">
                    <a href="{{ url()->previous() }}" 
                       class="flex items-center gap-2 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors font-medium text-sm">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>
                    
                    <button onclick="window.print()" 
                            class="flex items-center gap-2 bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors font-medium text-sm">
                        <i class="bi bi-printer"></i>
                        Cetak
                    </button>
                    
                    @if($transaction->status === 'proses_sewa' && \Carbon\Carbon::now()->gte(\Carbon\Carbon::parse($transaction->tgl_selesai)))
                        <a href="{{ route('transactions.showReturnForm', $transaction->id) }}" 
                           class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors font-medium text-sm">
                            <i class="bi bi-arrow-return-left"></i>
                            Pengembalian
                        </a>
                    @endif
                    
                    <a href="{{ route('transactions.my') }}" 
                       class="flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors font-medium text-sm">
                        <i class="bi bi-clock-history"></i>
                        Riwayat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.table-row');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                setTimeout(() => {
                    row.style.transition = 'opacity 0.3s ease';
                    row.style.opacity = '1';
                }, index * 100);
            });
            
            // Animate progress bar
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill) {
                setTimeout(() => {
                    progressFill.style.transition = 'width 1s ease-in-out';
                }, 500);
            }
        });
    </script>
</body>
</html>