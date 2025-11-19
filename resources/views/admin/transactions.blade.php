@extends('layouts.app')

@section('title', 'Manajemen Transaksi')

@section('content')
<div class="container-fluid px-0">
    <!-- Breadcrumb -->
    <div class="row mx-0">
        <div class="col-12 px-3">
            <ul class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
            </ul>
        </div>
    </div>

    <!-- Header dengan Filter -->
    <div class="row mx-0">
        <div class="col-12 px-3">
            <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
                <h1 class="h4 text-dark mb-0">Data Transactions</h1>
                <form method="GET" action="{{ route('admin.transactions') }}" class="d-flex align-items-center gap-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="proses_sewa" {{ request('status') == 'proses_sewa' ? 'selected' : '' }}>Proses Sewa</option>
                        <option value="menunggu_pengembalian" {{ request('status') == 'menunggu_pengembalian' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                        <option value="pengembalian_diterima" {{ request('status') == 'pengembalian_diterima' ? 'selected' : '' }}>Pengembalian Diterima</option>
                        <option value="terkena_denda" {{ request('status') == 'terkena_denda' ? 'selected' : '' }}>Terkena Denda</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>

                    <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Periode</option>
                        <option value="hari_ini" {{ request('periode') == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="minggu_ini" {{ request('periode') == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="bulan_ini" {{ request('periode') == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    </select>

                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Cari user / laptop..." value="{{ request('search') }}"
                           onkeypress="if(event.key === 'Enter'){ this.form.submit(); }">

                    @if(request('status') || request('periode') || request('search'))
                        <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Title -->
    <div class="row mx-0">
        <div class="col-12 px-3">
            <h2 class="h3 mb-3">Daftar Transaksi</h2>
        </div>
    </div>

    <!-- Table -->
    <div class="row mx-0">
        <div class="col-12 px-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>ID Transaksi</th>
                            <th>Laptop</th>
                            <th>Nama Penyewa</th>
                            <th>Jumlah</th>
                            <th>Tanggal Mulai</th>
                            <th>Durasi</th>
                            <th>Kontrak Selesai</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>KTP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $index => $trx)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-primary">TRX{{ str_pad($trx->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="fw-semibold">{{ $trx->laptop->name }}</td>
                            <td>{{ $trx->nama }}</td>
                            <td>{{ $trx->jumlah }}</td>
                            <td>{{ \Carbon\Carbon::parse($trx->tgl_mulai)->format('d-m-Y') }}</td>
                            <td>{{ $trx->durasi }} {{ ucfirst($trx->durasi_type) }}</td>
                            <td>
                                @if ($trx->tgl_selesai)
                                {{ \Carbon\Carbon::parse($trx->tgl_selesai)->format('d-m-Y') }}
                                @else
                                <span class="text-muted fst-italic">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                @php
                                $statusClass = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'proses_sewa' => 'primary',
                                    'menunggu_pengembalian' => 'info',
                                    'pengembalian_diterima' => 'secondary',
                                    'terkena_denda' => 'danger',
                                    'rejected' => 'danger'
                                ][$trx->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $trx->status)) }}
                                </span>

                                @if ($trx->status === 'terkena_denda' && $trx->denda > 0)
                                <div class="mt-1 text-danger small fw-bold">
                                    Denda: Rp {{ number_format($trx->denda, 0, ',', '.') }}
                                </div>
                                @endif
                            </td>
                            <td>
                                @if ($trx->ktp_path)
                                <a href="{{ asset('storage/' . $trx->ktp_path) }}" target="_blank" class="d-inline-block">
                                    <img src="{{ asset('storage/' . $trx->ktp_path) }}" alt="KTP"
                                        class="img-thumbnail"
                                        style="width:70px; height:70px; object-fit:cover; cursor:pointer;">
                                </a>
                                @else
                                <span class="text-muted fst-italic">KTP tidak tersedia</span>
                                @endif
                            </td>

                            <td>
                                @if ($trx->status == 'pending')
                                <form action="{{ route('transactions.approve', $trx->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle"></i> Approve
                                    </button>
                                </form>
                                
                                <!-- Tombol Reject dengan Modal -->
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="openRejectModal({{ $trx->id }})">
                                    <i class="bi bi-x-circle"></i> Reject
                                </button>
                                
                                @elseif($trx->status == 'approved')
                                <form action="{{ route('transactions.startRental', $trx->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning text-white">
                                        <i class="bi bi-play-circle"></i> Start Rental
                                    </button>
                                </form>
                                @elseif($trx->status == 'menunggu_pengembalian')
                                <!-- Tombol Lihat & Proses Pengembalian -->
                                <button onclick="openReturnDetailModal({{ $trx->id }})"
                                    class="btn btn-sm btn-info text-white">
                                    <i class="bi bi-eye"></i> Lihat & Proses
                                </button>
                                @elseif(in_array($trx->status, ['pengembalian_diterima', 'terkena_denda']))
                                <form action="{{ route('transactions.finish', $trx->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-check-circle"></i> Tandai Selesai
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Reject dengan Alasan -->
<div id="rejectModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                  rows="4" placeholder="Masukkan alasan penolakan transaksi..." required></textarea>
                        <div class="form-text">Alasan ini akan dikirimkan ke email penyewa.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail & Proses Pengembalian -->
<div id="returnDetailModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail & Proses Pengembalian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="processReturnForm" method="POST">
                @csrf
                <div class="modal-body" id="returnModalContent">
                    <!-- Content akan diisi oleh JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Proses Pengembalian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const transactions = @json($transactions);

    // Modal Reject
    function openRejectModal(transactionId) {
        const form = document.getElementById('rejectForm');
        form.action = `{{ url('transactions') }}/${transactionId}/reject`;
        document.getElementById('rejection_reason').value = '';
        new bootstrap.Modal(document.getElementById('rejectModal')).show();
    }

    // Modal Detail & Proses Pengembalian
    function openReturnDetailModal(id) {
        const data = transactions.find(t => t.id === id);
        if (data) {
            // Hitung keterlambatan
            const tglSelesai = new Date(data.tgl_selesai);
            const tglPengembalian = new Date(data.tgl_pengembalian);
            const selisihHari = Math.max(0, Math.ceil((tglPengembalian - tglSelesai) / (1000 * 60 * 60 * 24)));
            const dendaPerHari = data.total_price * 0.1;
            const dendaOtomatis = selisihHari * dendaPerHari;

            let html = `
                <div class="return-modal-content">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Detail Transaksi</h6>
                            <div class="detail-item">
                                <span class="detail-label">ID Transaksi:</span>
                                <span class="detail-value fw-semibold">TRX${String(data.id).padStart(3, '0')}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Laptop:</span>
                                <span class="detail-value fw-semibold">${data.laptop.name}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Nama Penyewa:</span>
                                <span class="detail-value">${data.nama}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Tanggal Sewa:</span>
                                <span class="detail-value">${data.tgl_mulai ? new Date(data.tgl_mulai).toLocaleDateString('id-ID') : '-'}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Tanggal Selesai:</span>
                                <span class="detail-value">${data.tgl_selesai ? new Date(data.tgl_selesai).toLocaleDateString('id-ID') : '-'}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Tanggal Kembali:</span>
                                <span class="detail-value">${data.tgl_pengembalian ? new Date(data.tgl_pengembalian).toLocaleDateString('id-ID') : '-'}</span>
                            </div>
                            <div class="detail-item ${selisihHari > 0 ? 'text-danger fw-bold' : ''}">
                                <span class="detail-label">Keterlambatan:</span>
                                <span class="detail-value">${selisihHari} hari</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Kondisi Pengembalian</h6>
                            <div class="detail-item">
                                <span class="detail-label">Kondisi Barang:</span>
                                <span class="detail-value">${data.kondisi_barang || '-'}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Catatan:</span>
                                <span class="detail-value">${data.catatan_pengembalian || '-'}</span>
                            </div>
                            ${data.foto_pengembalian 
                                ? `<div class="detail-item">
                                    <span class="detail-label">Foto Pengembalian:</span>
                                    <span class="detail-value">
                                        <a href="/storage/${data.foto_pengembalian}" target="_blank">
                                            <img src="/storage/${data.foto_pengembalian}" 
                                                 alt="Foto kondisi laptop" 
                                                 class="return-photo"/>
                                        </a>
                                    </span>
                                  </div>`
                                : ''
                            }
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Proses Pengembalian</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status Pengembalian</label>
                                    <select name="status" class="form-select" onchange="toggleDendaInput(this)">
                                        <option value="pengembalian_diterima">Terima Pengembalian</option>
                                        <option value="terkena_denda" ${selisihHari > 0 ? 'selected' : ''}>Terkena Denda</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Denda (Rp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="denda" id="dendaInput" 
                                               class="form-control" 
                                               value="${selisihHari > 0 ? Math.round(dendaOtomatis) : 0}"
                                               placeholder="Jumlah Denda"
                                               ${selisihHari > 0 ? '' : 'disabled'}>
                                        <button type="button" class="btn btn-outline-secondary" onclick="hitungDendaOtomatis(${data.id})">
                                            <i class="bi bi-calculator"></i> Hitung
                                        </button>
                                    </div>
                                    <div class="form-text ${selisihHari > 0 ? 'text-danger fw-semibold' : ''}">
                                        ${selisihHari > 0 
                                            ? `Keterlambatan: ${selisihHari} hari × Rp ${dendaPerHari.toLocaleString('id-ID')} = Rp ${dendaOtomatis.toLocaleString('id-ID')}`
                                            : 'Tidak ada keterlambatan'
                                        }
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="transaction_id" value="${data.id}">
                </div>
            `;

            document.getElementById('returnModalContent').innerHTML = html;
            
            // PERBAIKAN PENTING: Gunakan route Laravel yang sama seperti di kode bawah
            document.getElementById('processReturnForm').action = `{{ url('transactions/process-return') }}/${data.id}`;
            
            new bootstrap.Modal(document.getElementById('returnDetailModal')).show();
        }
    }

    function toggleDendaInput(select) {
        const dendaInput = document.getElementById('dendaInput');
        if (select.value === 'terkena_denda') {
            dendaInput.disabled = false;
            dendaInput.required = true;
        } else {
            dendaInput.disabled = true;
            dendaInput.required = false;
            dendaInput.value = 0;
        }
    }

    function hitungDendaOtomatis(transactionId) {
        const data = transactions.find(t => t.id === transactionId);
        if (data) {
            const tglSelesai = new Date(data.tgl_selesai);
            const tglPengembalian = new Date(data.tgl_pengembalian);
            const selisihHari = Math.max(0, Math.ceil((tglPengembalian - tglSelesai) / (1000 * 60 * 60 * 24)));
            const dendaPerHari = data.total_price * 0.1;
            const dendaOtomatis = selisihHari * dendaPerHari;

            document.getElementById('dendaInput').value = Math.round(dendaOtomatis);
            
            if (selisihHari > 0) {
                document.querySelector('select[name="status"]').value = 'terkena_denda';
                document.getElementById('dendaInput').disabled = false;
                document.getElementById('dendaInput').required = true;
            }
        }
    }

    // Validasi form sebelum submit
    document.addEventListener('DOMContentLoaded', function() {
        const processReturnForm = document.getElementById('processReturnForm');
        if (processReturnForm) {
            processReturnForm.addEventListener('submit', function(e) {
                const status = this.querySelector('select[name="status"]').value;
                const dendaInput = document.getElementById('dendaInput');
                
                if (status === 'terkena_denda') {
                    if (!dendaInput.value || dendaInput.value <= 0) {
                        e.preventDefault();
                        alert('Harap masukkan jumlah denda yang valid!');
                        dendaInput.focus();
                        return false;
                    }
                }
                
                return confirm('Apakah Anda yakin ingin memproses pengembalian ini?');
            });
        }
    });
</script>

<!-- CSS styles tetap sama seperti sebelumnya -->
<style>
/* Styles untuk modal pengembalian */
.return-modal-content .detail-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 12px;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.return-modal-content .detail-item:last-child {
    border-bottom: none;
}

.return-modal-content .detail-label {
    flex: 0 0 180px;
    color: #6c757d;
    font-weight: 500;
    padding-right: 15px;
}

.return-modal-content .detail-value {
    flex: 1;
    color: #212529;
    word-break: break-word;
}

.return-photo {
    max-width: 150px;
    height: auto;
    border-radius: 8px;
    border: 2px solid #dee2e6;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.return-photo:hover {
    transform: scale(1.05);
    border-color: #007bff;
}

/* Responsive design */
@media (max-width: 768px) {
    .return-modal-content .detail-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .return-modal-content .detail-label {
        flex: none;
        width: 100%;
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .return-modal-content .detail-value {
        flex: none;
        width: 100%;
    }
    
    .return-photo {
        max-width: 120px;
    }
}

/* Modal header styling */
.modal-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.modal-title {
    color: #2c3e50;
    font-weight: 600;
}

/* Form controls styling */
.form-select, .form-control {
    border: 1px solid #ced4da;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-select:focus, .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Button styling */
.btn-success {
    background-color: #198754;
    border-color: #198754;
}

.btn-success:hover {
    background-color: #157347;
    border-color: #146c43;
}

.btn-outline-secondary {
    color: #6c757d;
    border-color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
}

.container-fluid {
    width: 100%;
    max-width: 100%;
    padding-left: 0;
    padding-right: 0;
    margin-left: 0;
    margin-right: 0;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.table {
    width: 100%;
    margin-bottom: 0;
    min-width: 1200px;
}

.row {
    margin-left: 0;
    margin-right: 0;
}

.col-12 {
    padding-left: 0;
    padding-right: 0;
}

.bg-white.shadow-sm {
    margin-bottom: 1rem;
}

.breadcrumb {
    margin-bottom: 1rem;
    padding: 0.75rem 0;
}

.img-thumbnail:hover {
    opacity: 0.8;
    transition: opacity 0.2s ease;
}

@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0;
        padding-right: 0;
    }
    
    .bg-white.shadow-sm.p-3 {
        padding: 1rem !important;
    }
    
    .d-flex.justify-content-between.align-items-center {
        flex-direction: column;
        gap: 1rem;
    }
    
    .d-flex.align-items-center.gap-2 {
        flex-wrap: wrap;
        justify-content: center;
    }

    .row.mx-0 .col-12.px-3 {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }
}

@media (min-width: 769px) {
    .table-responsive {
        padding-left: 0;
        padding-right: 0;
    }
}
</style>
@endsection