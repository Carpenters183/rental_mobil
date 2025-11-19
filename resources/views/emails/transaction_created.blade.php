<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>🧾 Transaksi Baru - SEWAQU</title>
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
            background: #fef3c7;
            color: #92400e;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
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
        
        /* Tambahan untuk responsive */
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
            <h1 class="title">Transaksi Berhasil Dibuat</h1>
            <div class="subtitle">Pesanan Anda sedang diproses</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $transaction->nama }}</strong>,<br>
                Terima kasih telah memilih SEWAQU untuk kebutuhan sewa laptop Anda.
            </div>

            <!-- Transaction Details -->
            <div class="transaction-card">
                <div class="transaction-item">
                    <span class="transaction-label">Kode Transaksi</span>
                    <span class="transaction-value">#TRX-{{ $transaction->id }}-{{ date('Ymd', strtotime($transaction->created_at)) }}</span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Tanggal Transaksi</span>
                    <span class="transaction-value">{{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, H:i') }}</span>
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
                    <span class="transaction-label">Status</span>
                    <span class="transaction-value"><span class="status-badge">Menunggu Konfirmasi</span></span>
                </div>
                <div class="transaction-item">
                    <span class="transaction-label">Total Harga</span>
                    <span class="transaction-value total-price">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Action Required -->
            <div class="action-text">
                <strong>Selanjutnya:</strong> Tim kami akan memverifikasi transaksi Anda dalam 1x24 jam. 
                Anda akan menerima email konfirmasi ketika transaksi telah disetujui.
            </div>

            <div class="divider"></div>

            <p style="color: #4b5563; font-size: 14px; text-align: center;">
                Butuh bantuan? Hubungi kami di 
                <span class="highlight">ptsewa@sewaqu.com</span> 
                atau balas email ini.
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