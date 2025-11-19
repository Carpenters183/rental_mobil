<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>📬 Balasan Admin - SEWAQU</title>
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
        
        .report-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 6px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .info-label {
            color: #6b7280;
            font-weight: 500;
        }
        
        .info-value {
            color: #1f2937;
            font-weight: 600;
            text-align: right;
        }
        
        .reply-box {
            background: #f0f9ff;
            border: 2px solid #3b82f6;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            position: relative;
        }
        
        .reply-header {
            color: #1e40af;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .reply-content {
            color: #374151;
            line-height: 1.7;
            font-size: 15px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-in_progress { background: #fef3c7; color: #92400e; }
        .status-pending { background: #fef3c7; color: #92400e; }
        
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
        
        .highlight {
            color: #3b82f6;
            font-weight: 600;
        }
        
        .admin-signature {
            background: #f8fafc;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-value {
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
            <h1 class="title">📬 Balasan dari Admin</h1>
            <div class="subtitle">Tim Support telah membalas laporan Anda</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo, <strong>{{ $report->user->name }}</strong> 👋
            </div>

            <p>Berikut adalah balasan dari admin terkait laporan Anda:</p>

            <!-- Report Information -->
            <div class="report-info">
                <div class="info-item">
                    <span class="info-label">ID Laporan</span>
                    <span class="info-value">#RPT-{{ $report->id }}-{{ date('Ymd', strtotime($report->created_at)) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Subjek</span>
                    <span class="info-value">{{ $report->subject }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Lapor</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($report->created_at)->format('d M Y, H:i') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge status-{{ $report->status }}">
                            @if($report->status === 'pending')
                                Menunggu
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
            </div>

            <!-- Admin Reply -->
            <div class="reply-box">
                <div class="reply-header">
                    📝 Balasan dari Tim Support:
                </div>
                <div class="reply-content">
                    {{ $report->admin_reply }}
                </div>
            </div>

            <!-- Admin Signature -->
            <div class="admin-signature">
                <p style="margin: 0; color: #6b7280;">
                    Terima kasih atas kesabaran dan pengertiannya.<br>
                    <strong>Tim Support SEWAQU</strong> 💻
                </p>
            </div>

            <div style="height: 1px; background: #e5e7eb; margin: 24px 0;"></div>

            <p style="color: #4b5563; font-size: 14px; text-align: center;">
                Butuh bantuan lebih lanjut? Balas email ini atau hubungi 
                <span class="highlight">ptsewa@sewaqu.com</span>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-logo">SEWAQU</div>
            <p>
                Email ini dikirim otomatis oleh sistem. Anda dapat membalas email ini untuk berkomunikasi dengan admin.<br>
                &copy; {{ date('Y') }} SEWAQU. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>