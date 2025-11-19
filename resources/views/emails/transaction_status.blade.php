<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Status Transaksi</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 20px;
            color: #1f2937;
            line-height: 1.6;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .header {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .title {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }
        
        .subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 4px;
        }
        
        .content {
            padding: 32px;
        }
        
        .greeting {
            font-size: 16px;
            margin-bottom: 24px;
            color: #4b5563;
        }
        
        .transaction-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        
        .transaction-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 6px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .transaction-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .transaction-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        .transaction-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-proses_sewa { background: #dbeafe; color: #1e40af; }
        .status-menunggu_pengembalian { background: #fef3c7; color: #92400e; }
        .status-pengembalian_diterima { background: #d1fae5; color: #065f46; }
        .status-terkena_denda { background: #fef3c7; color: #92400e; }
        .status-selesai { background: #d1fae5; color: #065f46; }
        
        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 24px 0;
        }
        
        .footer {
            background: #f9fafb;
            padding: 24px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
        
        .footer-logo {
            color: #3b82f6;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .action-text {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            text-align: center;
        }
        
        .highlight {
            color: #3b82f6;
            font-weight: 600;
        }

        .total-price {
            color: #059669;
            font-size: 18px;
            font-weight: 700;
        }
        
        .message-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }

        /* New styles for rejection reason */
        .rejection-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #dc2626;
        }

        .rejection-title {
            color: #dc2626;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rejection-reason {
            color: #7f1d1d;
            line-height: 1.6;
            white-space: pre-line;
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px;
            }
            
            .transaction-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transaction-value {
                text-align: left;
                margin-top: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">SEWAQU</div>
            @switch($transaction->status)
                @case('pending')
                    <h1 class="title">⏳ Transaksi Sedang Diproses</h1>
                    @break
                @case('approved')
                    <h1 class="title">💳 Transaksi Disetujui</h1>
                    @break
                @case('rejected')
                    <h1 class="title">❌ Transaksi Ditolak</h1>
                    @break
                @case('proses_sewa')
                    <h1 class="title">🚚 Laptop Sudah Diambil</h1>
                    @break
                @case('menunggu_pengembalian')
                    <h1 class="title">📦 Menunggu Pengembalian</h1>
                    @break
                @case('pengembalian_diterima')
                    <h1 class="title">✅ Pengembalian Diterima</h1>
                    @break
                @case('terkena_denda')
                    <h1 class="title">⚠️ Pengembalian dengan Denda</h1>
                    @break
                @case('selesai')
                    <h1 class="title">🎉 Transaksi Selesai</h1>
                    @break
                @default
                    <h1 class="title">📢 Status Transaksi Diperbarui</h1>
            @endswitch
            <div class="subtitle">Update Status Transaksi Anda</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $transaction->nama }}</strong> 👋,
            </div>

            <!-- Rejection Reason (Hanya ditampilkan jika status rejected dan ada alasan) -->
            @if($transaction->status === 'rejected' && isset($rejectionReason) && $rejectionReason)
            <div class="rejection-box">
                <div class="rejection-title">
                    <span>📝 Alasan Penolakan</span>
                </div>
                <div class="rejection-reason">
                    {{ $rejectionReason }}
                </div>
            </div>
            @endif

            <!-- Transaction Details -->
            <div class="transaction-card">
                <div class="transaction-item">
                    <span class="transaction-label">Kode Transaksi</span>
                    <span class="transaction-value">#TRX-{{ $transaction->id }}-{{ date('Ymd', strtotime($transaction->created_at)) }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Laptop</span>
                    <span class="transaction-value">{{ $transaction->laptop->name }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Jumlah</span>
                    <span class="transaction-value">{{ $transaction->jumlah }} unit</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Tanggal Mulai</span>
                    <span class="transaction-value">{{ \Carbon\Carbon::parse($transaction->tgl_mulai)->format('d M Y') }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Durasi Sewa</span>
                    <span class="transaction-value">{{ $transaction->durasi }} {{ ucfirst($transaction->durasi_type) }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Tanggal Selesai</span>
                    <span class="transaction-value">{{ \Carbon\Carbon::parse($transaction->tgl_selesai)->format('d M Y') }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Total Harga</span>
                    <span class="transaction-value total-price">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Status</span>
                    <span class="transaction-value">
                        <span class="status-badge status-{{ $transaction->status }}">
                            @switch($transaction->status)
                                @case('pending') Menunggu Konfirmasi @break
                                @case('approved') Disetujui @break
                                @case('rejected') Ditolak @break
                                @case('proses_sewa') Proses Sewa @break
                                @case('menunggu_pengembalian') Menunggu Pengembalian @break
                                @case('pengembalian_diterima') Pengembalian Diterima @break
                                @case('terkena_denda') Terkena Denda @break
                                @case('selesai') Selesai @break
                                @default {{ $transaction->status }}
                            @endswitch
                        </span>
                    </span>
                </div>
                @if($transaction->status === 'terkena_denda' && isset($transaction->denda))
                <div class="transaction-item">
                    <span class="transaction-label">Denda</span>
                    <span class="transaction-value" style="color: #dc2626; font-weight: 700;">Rp {{ number_format($transaction->denda, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>

            <!-- Status Message -->
            <div class="message-box">
                @if($transaction->status === 'proses_sewa')
                    <p><strong>Laptop sudah diambil! 🎉</strong></p>
                    <p>Transaksi Anda untuk <strong>{{ $transaction->laptop->name }}</strong> telah <strong>DIBAYAR</strong> dan laptop sudah <strong>diambil di kantor kami</strong>.</p>
                    <p>Terima kasih telah melakukan transaksi. Harap simpan email ini sebagai bukti pengambilan.</p>
                @else
                    @if ($transaction->status === 'approved')
                        <p><strong>Transaksi Disetujui! 🎉</strong></p>
                        <p>Transaksi Anda telah <strong>disetujui!</strong> Silakan datang ke kantor kami untuk pembayaran dan pengambilan laptop.</p>
                    @elseif ($transaction->status === 'rejected')
                        <p><strong>Transaksi Ditolak</strong></p>
                        <p>Mohon maaf, transaksi Anda <strong>ditolak</strong>.</p>
                        @if(isset($rejectionReason) && $rejectionReason)
                            <p>Silakan periksa alasan penolakan di atas untuk informasi lebih lanjut.</p>
                        @else
                            <p>Silakan hubungi admin untuk info lebih lanjut.</p>
                        @endif
                    @elseif ($transaction->status === 'menunggu_pengembalian')
                        <p><strong>Menunggu Pengembalian</strong></p>
                        <p>Permintaan pengembalian Anda telah diajukan dan sedang menunggu verifikasi admin.</p>
                    @elseif ($transaction->status === 'pengembalian_diterima')
                        <p><strong>Pengembalian Diterima! ✅</strong></p>
                        <p>Pengembalian Anda telah <strong>diterima</strong>. Terima kasih telah menjaga kondisi laptop.</p>
                    @elseif ($transaction->status === 'terkena_denda')
                        <p><strong>Pengembalian dengan Denda</strong></p>
                        <p>Pengembalian Anda dikenai <strong>denda sebesar Rp {{ number_format($transaction->denda, 0, ',', '.') }}</strong>.<br>
                        Silakan datang ke kantor untuk mengembalikan laptop dan melakukan pembayaran denda.</p>
                    @elseif ($transaction->status === 'selesai')
                        <p><strong>Transaksi Selesai! 🎉</strong></p>
                        <p>Terima kasih telah melakukan transaksi di <strong>SEWAQU</strong>! Kami berharap Anda puas dengan layanan kami 🙌</p>
                    @else
                        <p>Status transaksi Anda telah diperbarui. Tim kami akan segera memproses transaksi Anda.</p>
                    @endif
                @endif
            </div>

            <div class="action-text">
                <strong>Waktu Update:</strong> {{ \Carbon\Carbon::parse($transaction->updated_at)->format('d M Y H:i') }}
            </div>

            <div class="divider"></div>

            <p style="color: #4b5563; font-size: 14px; text-align: center;">
                Butuh bantuan? Hubungi kami di 
                <span class="highlight">ptsewa@sewaqu.com</span>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-logo">SEWAQU</div>
            <p>
                Email ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.<br>
                &copy; {{ date('Y') }} SEWAQU. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>