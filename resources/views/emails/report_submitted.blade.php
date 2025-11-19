<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>📢 Laporan Diterima - SEWAQU</title>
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
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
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
        
        .report-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #8b5cf6;
        }
        
        .report-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .report-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .report-label {
            color: #6b7280;
            font-weight: 500;
            min-width: 120px;
        }
        
        .report-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
            flex: 1;
        }
        
        .status-badge {
            display: inline-block;
            background: #fef3c7;
            color: #92400e;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .message-box {
            background: #faf5ff;
            border: 1px solid #e9d5ff;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
        }
        
        .info-box {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            text-align: center;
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
            color: #8b5cf6;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .highlight {
            color: #3b82f6;
            font-weight: 600;
        }
        
        .image-notice {
            background: #fefce8;
            border: 1px solid #fef08a;
            border-radius: 6px;
            padding: 12px;
            margin: 15px 0;
            text-align: center;
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px;
            }
            
            .report-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .report-value {
                text-align: left;
                margin-top: 4px;
            }
            
            .report-label {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">SEWAQU</div>
            <h1 class="title">📢 Laporan Diterima</h1>
            <div class="subtitle">Laporan Anda sedang diproses</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $report->user->name }}</strong> 👋,
            </div>

            <p>Terima kasih telah mengirim laporan terkait transaksi Anda. Tim support kami telah menerima laporan Anda dan akan segera menindaklanjutinya.</p>

            <!-- Report Details -->
            <div class="report-card">
                <div class="report-item">
                    <span class="report-label">ID Laporan</span>
                    <span class="report-value">#RPT-{{ $report->id }}-{{ date('Ymd', strtotime($report->created_at)) }}</span>
                </div>
                <div class="report-item">
                    <span class="report-label">ID Transaksi</span>
                    <span class="report-value">#TRX-{{ $report->transaction_id }}</span>
                </div>
                <div class="report-item">
                    <span class="report-label">Subjek</span>
                    <span class="report-value">{{ $report->subject }}</span>
                </div>
                <div class="report-item">
                    <span class="report-label">Status</span>
                    <span class="report-value">
                        <span class="status-badge">
                            @if($report->status === 'pending')
                                Menunggu Review
                            @elseif($report->status === 'in_progress')
                                Sedang Diproses
                            @elseif($report->status === 'resolved')
                                Selesai
                            @else
                                {{ ucfirst($report->status) }}
                            @endif
                        </span>
                    </span>
                </div>
                <div class="report-item">
                    <span class="report-label">Tanggal Lapor</span>
                    <span class="report-value">{{ \Carbon\Carbon::parse($report->created_at)->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <!-- Message Content -->
            <div class="message-box">
                <strong>📝 Pesan Laporan:</strong>
                <p style="margin: 8px 0 0 0; color: #4b5563; font-style: italic;">
                    "{{ $report->message }}"
                </p>
            </div>

            @if($report->image)
            <div class="image-notice">
                <strong>📎 Foto Bukti Terlampir</strong>
                <p style="margin: 5px 0 0 0; font-size: 14px; color: #6b7280;">
                    Foto bukti telah disertakan dalam email ini sebagai lampiran.
                </p>
            </div>
            @endif

            <!-- Info Box -->
            <div class="info-box">
                <p style="margin: 0;">
                    <strong>⏳ Proses Selanjutnya</strong><br>
                    Mohon tunggu hingga admin memeriksa dan membalas laporan Anda. 
                    Biasanya kami akan merespons dalam 1-2 hari kerja.
                </p>
            </div>

            <div class="divider"></div>

            <p style="color: #4b5563; font-size: 14px; text-align: center;">
                Butuh bantuan lebih lanjut? Hubungi kami di 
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