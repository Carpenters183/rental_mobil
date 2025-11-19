<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Final Invoice #{{ $transaction->id }} - SEWAQU</title>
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
        $returnDate = $transaction->tgl_pengembalian ? Carbon::parse($transaction->tgl_pengembalian) : null;

        $finishDate = $returnDate ?? $end;
        $totalDays = $start->diffInDays($finishDate) + 1;
        $months = floor($totalDays / 30);
        $days = $totalDays % 30;

        $lateDays = $returnDate && $returnDate->gt($end) ? $end->diffInDays($returnDate) : 0;
        $denda = $lateDays > 0 ? $lateDays * 50000 : 0;
        
        $grandTotal = $transaction->total_price + $denda;
    @endphp

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-laptop text-xl text-gray-700"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">SEWAQU</h1>
                            <p class="text-gray-500 text-sm">Laptop Rental Service</p>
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
                        <h2 class="text-lg font-bold text-gray-900 mb-1">FINAL INVOICE</h2>
                        <p class="text-gray-600 text-sm"><strong>No:</strong> INV-{{ $transaction->id }}-F</p>
                        <p class="text-gray-600 text-sm"><strong>Tanggal:</strong> {{ now()->format('d M Y') }}</p>
                    </div>
                    
                    @if($lateDays > 0)
                        <div class="mt-2 status-badge bg-red-100 text-red-700 border border-red-200">
                            <i class="bi bi-exclamation-triangle"></i>
                            Terlambat {{ $lateDays }} hari
                        </div>
                    @else
                        <div class="mt-2 status-badge bg-green-100 text-green-700 border border-green-200">
                            <i class="bi bi-check-circle"></i>
                            Tepat Waktu
                        </div>
                    @endif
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
                            <span class="font-medium text-green-600 capitalize">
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
                            <span class="text-gray-600">Pengembalian</span>
                            <span class="font-medium {{ $returnDate ? 'text-gray-900' : 'text-orange-600' }}">
                                {{ $returnDate ? $returnDate->format('d M Y') : 'Belum dikembalikan' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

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
                                            <p class="text-xs text-gray-500">Sewa laptop</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center py-3 px-4">
                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-medium">
                                        @if ($months > 0)
                                            {{ $months }} bln
                                        @endif
                                        @if ($days > 0)
                                            {{ $days }} hr
                                        @endif
                                    </span>
                                </td>
                                <td class="text-center py-3 px-4 font-medium text-gray-900 text-sm">
                                    {{ $transaction->jumlah }}
                                </td>
                                <td class="text-center py-3 px-4 text-gray-600 text-sm">
                                    Rp {{ number_format($transaction->laptop->price_per_day, 0, ',', '.') }}
                                </td>
                                <td class="text-right py-3 px-4 font-medium text-gray-900 text-sm">
                                    Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                </td>
                            </tr>

                            <!-- Denda Row -->
                            @if ($lateDays > 0)
                                <tr class="table-row border-b border-gray-200 bg-red-50">
                                    <td class="py-3 px-4" colspan="4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-red-100 rounded flex items-center justify-center">
                                                <i class="bi bi-exclamation-triangle text-red-600 text-sm"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-red-900 text-sm">Denda Keterlambatan</p>
                                                <p class="text-xs text-red-600">{{ $lateDays }} hari x Rp 50.000/hari</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right py-3 px-4 font-medium text-red-700 text-sm">
                                        Rp {{ number_format($denda, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endif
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
                @if($lateDays > 0)
                <div class="flex justify-between items-center mb-2">
                    <p class="text-red-600 text-sm">Denda Keterlambatan</p>
                    <p class="text-red-600 text-sm">+ Rp {{ number_format($denda, 0, ',', '.') }}</p>
                </div>
                @endif
                <div class="border-t border-gray-300 my-3 pt-3">
                    <div class="flex justify-between items-center">
                        <p class="text-lg font-semibold text-gray-900">Grand Total</p>
                        <p class="text-xl font-bold text-gray-900">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Notes & Additional Info -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                @if ($transaction->catatan_pengembalian || $transaction->catatan)
                    <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                        <h3 class="text-base font-medium text-gray-900 mb-2 flex items-center gap-2">
                            <i class="bi bi-chat-left-text text-yellow-600"></i>
                            Catatan
                        </h3>
                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ $transaction->catatan_pengembalian ?? $transaction->catatan ?? 'Tidak ada catatan' }}
                        </p>
                    </div>
                @endif

                <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                    <h3 class="text-base font-medium text-gray-900 mb-2 flex items-center gap-2">
                        <i class="bi bi-info-circle text-blue-600"></i>
                        Informasi
                    </h3>
                    <div class="space-y-1 text-xs text-gray-700">
                        <p class="flex items-center gap-2">
                            <i class="bi bi-check-circle text-blue-500"></i>
                            Invoice ini sah sebagai bukti transaksi
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="bi bi-shield-check text-blue-500"></i>
                            Transaksi telah diverifikasi
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center py-4 border-t border-gray-200">
                <p class="text-gray-600 text-sm mb-1">
                    Terima kasih telah mempercayai layanan SEWAQU
                </p>
                <p class="text-xs text-gray-500">
                    Invoice ini sah dan berlaku tanpa tanda tangan • www.sewaqu.com
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="no-print bg-gray-50 border-t border-gray-200 p-4">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2 text-gray-500 text-sm">
                    <i class="bi bi-info-circle"></i>
                    <span>Invoice #{{ $transaction->id }} • {{ now()->format('d M Y H:i') }}</span>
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
        });
    </script>
</body>
</html>