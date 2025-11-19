@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100">
  <header class="bg-white shadow p-4">
    <div class="flex justify-between items-center">
      <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
      <div class="flex gap-2">
        <button id="exportBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          Export Excel
        </button>
        <button id="refreshBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          Refresh
        </button>
      </div>
    </div>
  </header>

  <main class="p-4">
    <!-- Cards Statistik - Lebar penuh -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-5 shadow-lg flex flex-col items-center transform hover:scale-105 transition-transform duration-200">
        <div class="text-3xl font-bold">{{ $totalUsers }}</div>
        <div class="mt-1 text-base font-medium">Total User</div>
        <div class="text-xs opacity-80 mt-1">Semua pengguna</div>
      </div>

      <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-5 shadow-lg flex flex-col items-center transform hover:scale-105 transition-transform duration-200">
        <div class="text-3xl font-bold">{{ $totalLaptops }}</div>
        <div class="mt-1 text-base font-medium">Total Laptop</div>
        <div class="text-xs opacity-80 mt-1">Inventaris laptop</div>
      </div>

      <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl p-5 shadow-lg flex flex-col items-center transform hover:scale-105 transition-transform duration-200">
        <div class="text-3xl font-bold">{{ $activeRentals }}</div>
        <div class="mt-1 text-base font-medium">Sewa Aktif</div>
        <div class="text-xs opacity-80 mt-1">Sedang disewa</div>
      </div>

      <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl p-5 shadow-lg flex flex-col items-center transform hover:scale-105 transition-transform duration-200">
        <div class="text-3xl font-bold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        <div class="mt-1 text-base font-medium">Total Pendapatan</div>
        <div class="text-xs opacity-80 mt-1">Keseluruhan</div>
      </div>
    </div>

    <!-- Quick Actions - Lebar penuh -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <a href="{{ route('users.index') }}" class="bg-white p-3 rounded-lg shadow hover:shadow-md transition-shadow border-l-4 border-blue-500">
        <div class="flex items-center gap-2">
          <div class="bg-blue-100 p-2 rounded-lg">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-800 text-sm">Kelola User</h3>
            <p class="text-xs text-gray-600">Manajemen pengguna</p>
          </div>
        </div>
      </a>

      <a href="{{ route('laptops.index') }}" class="bg-white p-3 rounded-lg shadow hover:shadow-md transition-shadow border-l-4 border-green-500">
        <div class="flex items-center gap-2">
          <div class="bg-green-100 p-2 rounded-lg">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-800 text-sm">Kelola Laptop</h3>
            <p class="text-xs text-gray-600">Data inventaris</p>
          </div>
        </div>
      </a>

      <a href="{{ route('admin.transactions') }}" class="bg-white p-3 rounded-lg shadow hover:shadow-md transition-shadow border-l-4 border-yellow-500">
        <div class="flex items-center gap-2">
          <div class="bg-yellow-100 p-2 rounded-lg">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-800 text-sm">Transaksi</h3>
            <p class="text-xs text-gray-600">Kelola penyewaan</p>
          </div>
        </div>
      </a>

      <a href="{{ route('admin.reports.index') }}" class="bg-white p-3 rounded-lg shadow hover:shadow-md transition-shadow border-l-4 border-purple-500">
        <div class="flex items-center gap-2">
          <div class="bg-purple-100 p-2 rounded-lg">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-800 text-sm">Laporan</h3>
            <p class="text-xs text-gray-600">Data laporan</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Grafik - Lebar penuh dengan layout yang lebih baik -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-6">
      <!-- Grafik Jumlah Sewa -->
      <div class="bg-white p-4 rounded-xl shadow">
        <div class="flex justify-between items-center mb-3">
          <h2 class="text-lg font-bold text-gray-800">Trend Penyewaan Bulanan</h2>
          <div class="flex gap-1">
            <button class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors" onclick="toggleDataset(0)">Toggle</button>
          </div>
        </div>
        <div class="h-64">
          <canvas id="rentalsChart"></canvas>
        </div>
      </div>

      <!-- Grafik Pendapatan -->
      <div class="bg-white p-4 rounded-xl shadow">
        <div class="flex justify-between items-center mb-3">
          <h2 class="text-lg font-bold text-gray-800">Pendapatan Bulanan</h2>
          <div class="flex gap-1">
            <button class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded transition-colors" onclick="toggleDataset(1)">Toggle</button>
          </div>
        </div>
        <div class="h-64">
          <canvas id="incomeChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Data Terbaru - Lebar penuh dengan layout yang lebih baik -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
      <!-- Transaksi Terbaru -->
      <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="text-lg font-bold text-gray-800 mb-3">Transaksi Terbaru</h2>
        <div class="overflow-x-auto">
          <table class="w-full text-xs">
            <thead>
              <tr class="border-b">
                <th class="text-left py-2 px-2">User</th>
                <th class="text-left py-2 px-2">Laptop</th>
                <th class="text-left py-2 px-2">Status</th>
                <th class="text-right py-2 px-2">Total</th>
              </tr>
            </thead>
            <tbody>
              @php
                $recentTransactions = \App\Models\Transaction::with(['user', 'laptop'])
                    ->orderBy('created_at', 'desc')
                    ->take(6)
                    ->get();
              @endphp
              @forelse($recentTransactions as $transaction)
              <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-2 truncate max-w-[100px]">{{ $transaction->user->name ?? 'N/A' }}</td>
                <td class="py-2 px-2 truncate max-w-[120px]">{{ $transaction->laptop->name ?? 'N/A' }}</td>
                <td class="py-2 px-2">
                  <span class="px-2 py-1 rounded-full text-xs 
                    {{ $transaction->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    {{ $transaction->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                    {{ $transaction->status === 'proses_sewa' ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $transaction->status === 'selesai' ? 'bg-gray-100 text-gray-800' : '' }}
                    {{ $transaction->status === 'menunggu_pengembalian' ? 'bg-orange-100 text-orange-800' : '' }}
                    {{ $transaction->status === 'terkena_denda' ? 'bg-red-100 text-red-800' : '' }}
                  ">
                    {{ ucfirst(str_replace('_', ' ', $transaction->status)) }}
                  </span>
                </td>
                <td class="py-2 px-2 text-right whitespace-nowrap">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="py-3 text-center text-gray-500">Tidak ada transaksi terbaru</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Laptop Paling Populer -->
      <div class="bg-white p-4 rounded-xl shadow">
        <h2 class="text-lg font-bold text-gray-800 mb-3">Laptop Paling Populer</h2>
        <div class="space-y-2">
          @php
            $popularLaptops = \App\Models\Laptop::withCount(['transactions as rental_count' => function($query) {
                $query->whereIn('status', ['selesai', 'proses_sewa', 'menunggu_pengembalian']);
            }])
            ->orderBy('rental_count', 'desc')
            ->take(6)
            ->get();
          @endphp
          @forelse($popularLaptops as $laptop)
          <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
            <div class="flex items-center gap-2 flex-1 min-w-0">
              @php
                $photos = [];
                if (!empty($laptop->photo_path)) {
                  if (is_array($laptop->photo_path)) {
                    $photos = $laptop->photo_path;
                  } else {
                    $decoded = json_decode($laptop->photo_path, true);
                    $photos = is_array($decoded) ? $decoded : [];
                  }
                }
              @endphp
              @if(count($photos) > 0)
                <img src="{{ asset('uploads/' . $photos[0]) }}" 
                     alt="{{ $laptop->name }}" 
                     class="w-8 h-8 object-cover rounded flex-shrink-0">
              @else
                <div class="w-8 h-8 bg-gray-200 rounded flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </div>
              @endif
              <div class="min-w-0 flex-1">
                <h4 class="font-medium text-gray-800 text-sm truncate">{{ $laptop->name }}</h4>
                <p class="text-xs text-gray-600 truncate">{{ ucfirst($laptop->brand) }}</p>
              </div>
            </div>
            <div class="text-right flex-shrink-0 ml-2">
              <div class="font-semibold text-blue-600 text-sm">{{ $laptop->rental_count }}x</div>
              <div class="text-xs text-gray-600">Stok: {{ $laptop->stock }}</div>
            </div>
          </div>
          @empty
          <div class="text-center text-gray-500 py-3">Tidak ada data laptop</div>
          @endforelse
        </div>
      </div>
    </div>
  </main>

  <!-- Modal Export -->
  <div id="exportModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
      <h3 class="text-xl font-bold text-gray-800 mb-4">Export Data ke Excel</h3>
      <div class="space-y-3">
        <button onclick="exportData('transactions')" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg flex items-center justify-between transition-colors">
          <span>Data Transaksi</span>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </button>
        
        <button onclick="exportData('users')" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg flex items-center justify-between transition-colors">
          <span>Data User</span>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </button>
        
        <button onclick="exportData('laptops')" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-3 px-4 rounded-lg flex items-center justify-between transition-colors">
          <span>Data Laptop</span>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </button>
        
        <button onclick="exportData('reports')" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg flex items-center justify-between transition-colors">
          <span>Data Laporan</span>
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
        </button>
      </div>
      <div class="mt-4 flex gap-2">
        <button onclick="closeExportModal()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors">
          Batal
        </button>
      </div>
    </div>
  </div>

<script>
  // Data dari controller
  const months = @json($months);
  const rentals = @json($rentalsPerMonth);
  const income = @json($incomePerMonth);

  // Inisialisasi charts
  let rentalsChart, incomeChart;

  function initCharts() {
    // Grafik Jumlah Sewa
    rentalsChart = new Chart(document.getElementById('rentalsChart'), {
      type: 'line',
      data: {
        labels: months,
        datasets: [{
          label: 'Jumlah Sewa',
          data: rentals,
          borderColor: 'rgb(59,130,246)',
          backgroundColor: 'rgba(59,130,246,0.1)',
          tension: 0.4,
          fill: true,
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            labels: {
              boxWidth: 12,
              font: {
                size: 11
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1,
              font: {
                size: 10
              }
            }
          },
          x: {
            ticks: {
              font: {
                size: 10
              }
            }
          }
        }
      }
    });

    // Grafik Pendapatan
    incomeChart = new Chart(document.getElementById('incomeChart'), {
      type: 'bar',
      data: {
        labels: months,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: income,
          backgroundColor: 'rgba(34,197,94,0.7)',
          borderRadius: 6,
          borderWidth: 1,
          borderColor: 'rgba(34,197,94,1)'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            labels: {
              boxWidth: 12,
              font: {
                size: 11
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => 'Rp ' + value.toLocaleString('id-ID'),
              font: {
                size: 10
              }
            }
          },
          x: {
            ticks: {
              font: {
                size: 10
              }
            }
          }
        }
      }
    });
  }

  // Toggle dataset visibility
  function toggleDataset(chartIndex) {
    if (chartIndex === 0 && rentalsChart) {
      const meta = rentalsChart.getDatasetMeta(0);
      meta.hidden = !meta.hidden;
      rentalsChart.update();
    } else if (chartIndex === 1 && incomeChart) {
      const meta = incomeChart.getDatasetMeta(0);
      meta.hidden = !meta.hidden;
      incomeChart.update();
    }
  }

  // Export functionality
  document.getElementById('exportBtn').addEventListener('click', () => {
    document.getElementById('exportModal').classList.remove('hidden');
  });

  function closeExportModal() {
    document.getElementById('exportModal').classList.add('hidden');
  }

  async function exportData(type) {
    try {
      showLoading();
      const response = await fetch(`/admin/export/${type}`);
      const data = await response.json();
      
      hideLoading();
      
      if (data.success && data.file_url) {
        // Download file
        const link = document.createElement('a');
        link.href = data.file_url;
        link.download = data.filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        closeExportModal();
        
        // Show success message
        alert('Data berhasil diekspor! File akan didownload secara otomatis.');
      } else {
        alert('Gagal mengekspor data: ' + (data.message || 'Unknown error'));
      }
    } catch (error) {
      hideLoading();
      console.error('Export error:', error);
      alert('Terjadi kesalahan saat mengekspor data');
    }
  }

  function showLoading() {
    const buttons = document.querySelectorAll('#exportModal button');
    buttons.forEach(btn => {
      const originalText = btn.innerHTML;
      btn.setAttribute('data-original', originalText);
      btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengexport...';
      btn.disabled = true;
    });
  }

  function hideLoading() {
    const buttons = document.querySelectorAll('#exportModal button');
    buttons.forEach(btn => {
      const originalText = btn.getAttribute('data-original');
      if (originalText) {
        btn.innerHTML = originalText;
      }
      btn.disabled = false;
    });
  }

  // Refresh functionality
  document.getElementById('refreshBtn').addEventListener('click', () => {
    window.location.reload();
  });

  // Close modal when clicking outside
  document.getElementById('exportModal').addEventListener('click', (e) => {
    if (e.target.id === 'exportModal') {
      closeExportModal();
    }
  });

  // Initialize charts when page loads
  document.addEventListener('DOMContentLoaded', initCharts);
</script>
</body>
</html>
@endsection