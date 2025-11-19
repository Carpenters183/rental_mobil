<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengembalian | SEWAQU</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #1d4ed8;
            --secondary: #6b7280;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --light: #f8fafc;
            --dark: #1f2937;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        .background-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        .return-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 900px; /* Diperlebar dari 600px ke 900px */
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin: 20px;
        }

        .return-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 1rem;
            filter: brightness(0) invert(1);
        }

        .return-title {
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            font-size: 1.75rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
        }

        .return-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
        }

        .form-container {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Dua kolom side by side */
            gap: 2rem;
            align-items: start;
        }

        .transaction-info {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: fit-content;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }

        .info-value {
            font-weight: 600;
            color: white;
            font-size: 0.95rem;
        }

        .form-section {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            font-weight: 600;
            color: white;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .form-control {
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
        }

        .form-select {
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .form-select option {
            background: #2d3748;
            color: white;
        }

        .upload-box {
            border: 2px dashed rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.08);
        }

        .upload-box:hover {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
        }

        .upload-box.dragover {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.2);
        }

        .upload-icon {
            font-size: 2rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.75rem;
        }

        .upload-text {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .upload-hint {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 10px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
            color: white;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            padding: 0.8rem 2rem;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            color: white;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            grid-column: 1 / -1; /* Tombol memanjang di kedua kolom */
        }

        .preview-container {
            text-align: center;
            margin-top: 1rem;
        }

        .preview-image {
            width: 100%;
            max-width: 300px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--primary);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .alert {
            border-radius: 10px;
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            grid-column: 1 / -1; /* Alert memanjang di kedua kolom */
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.3);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-badge.badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        @media (max-width: 768px) {
            .return-card {
                padding: 2rem 1.5rem;
                margin: 15px;
                max-width: 95%;
            }
            
            .form-container {
                grid-template-columns: 1fr; /* Satu kolom di mobile */
                gap: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .transaction-info {
                padding: 1.25rem;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(20px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        .return-card {
            animation: fadeIn 0.8s ease-out;
        }

        /* Loading state for buttons */
        .btn-loading {
            position: relative;
            color: transparent !important;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>

<body>
    <!-- Background Video -->
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('assets/img/asus-rog.3840x2160.mp4') }}" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <div class="return-card">
        <div class="return-header">
            <img src="{{ asset('images/logo3.png') }}" alt="SEWAQU" class="logo">
            <h1 class="return-title">Form Pengembalian</h1>
            <p class="return-subtitle">Lengkapi form untuk mengembalikan laptop</p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-container">
            {{-- Kolom Kiri: Informasi Transaksi --}}
            <div class="transaction-info">
                <h5 class="text-white mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informasi Transaksi
                </h5>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-laptop me-2"></i>Nama Laptop
                    </span>
                    <span class="info-value">{{ $transaction->laptop->name ?? 'Tidak Ditemukan' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-calendar me-2"></i>Tanggal Mulai
                    </span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($transaction->tgl_mulai)->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-clock me-2"></i>Durasi Sewa
                    </span>
                    <span class="info-value">{{ $transaction->durasi }} {{ ucfirst($transaction->durasi_type) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-box me-2"></i>Jumlah Unit
                    </span>
                    <span class="info-value">{{ $transaction->jumlah }} unit</span>
                </div>
                <div class="info-item">
                    <span class="info-label">
                        <i class="fas fa-tag me-2"></i>Status
                    </span>
                    <span class="status-badge badge-warning">
                        <i class="fas fa-sync-alt"></i>
                        Menunggu Pengembalian
                    </span>
                </div>
            </div>

            {{-- Kolom Kanan: Form Input --}}
            <div class="form-section">
                <form action="{{ route('transactions.submitReturn', $transaction->id) }}" method="POST" enctype="multipart/form-data" id="returnForm">
                    @csrf

                    {{-- Tanggal Pengembalian --}}
                    <div class="form-group">
                        <label for="tgl_pengembalian" class="form-label">
                            <i class="fas fa-calendar-check me-2"></i>Tanggal Pengembalian
                        </label>
                        <input type="date" name="tgl_pengembalian" id="tgl_pengembalian"
                            value="{{ now()->format('Y-m-d') }}" class="form-control" readonly>
                        <small class="text-muted" style="color: rgba(255, 255, 255, 0.6) !important;">
                            Tanggal pengembalian diisi otomatis dengan hari ini
                        </small>
                    </div>

                    {{-- Kondisi Barang --}}
                    <div class="form-group">
                        <label for="kondisi_barang" class="form-label">
                            <i class="fas fa-clipboard-check me-2"></i>Kondisi Barang
                        </label>
                        <select name="kondisi_barang" id="kondisi_barang" class="form-select" required>
                            <option value="">-- Pilih Kondisi Laptop --</option>
                            <option value="baik" {{ old('kondisi_barang') == 'baik' ? 'selected' : '' }}>
                                Baik - Tidak ada kerusakan
                            </option>
                            <option value="rusak_ringan" {{ old('kondisi_barang') == 'rusak_ringan' ? 'selected' : '' }}>
                                Rusak Ringan - Goresan minor, fungsi normal
                            </option>
                            <option value="rusak_berat" {{ old('kondisi_barang') == 'rusak_berat' ? 'selected' : '' }}>
                                Rusak Berat - Komponen rusak, perlu perbaikan
                            </option>
                        </select>
                    </div>

                    {{-- Foto Kondisi Laptop --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-camera me-2"></i>Foto Kondisi Laptop
                        </label>
                        <div class="upload-box" id="uploadBox">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Klik atau seret foto kondisi laptop di sini</div>
                            <div class="upload-hint">JPG, PNG (Maks. 2MB)</div>
                            <input type="file" name="foto_kondisi" id="foto_kondisi" class="d-none" accept="image/*" required>
                        </div>
                        
                        {{-- Preview Foto --}}
                        <div class="preview-container">
                            <img id="previewImage" src="#" alt="Preview Foto Kondisi" class="preview-image d-none">
                        </div>
                    </div>

                    {{-- Catatan Pengembalian --}}
                    <div class="form-group">
                        <label for="catatan_pengembalian" class="form-label">
                            <i class="fas fa-sticky-note me-2"></i>Catatan Pengembalian (Opsional)
                        </label>
                        <textarea name="catatan_pengembalian" id="catatan_pengembalian" rows="3"
                            placeholder="Contoh: Layar sedikit tergores, keyboard normal, baterai masih bagus..."
                            class="form-control">{{ old('catatan_pengembalian') }}</textarea>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="action-buttons">
            <a href="{{ route('transactions.my') }}" class="btn btn-secondary flex-fill">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <button type="submit" form="returnForm" class="btn btn-primary flex-fill" id="submitBtn">
                <i class="fas fa-paper-plane me-2"></i>Ajukan Pengembalian
            </button>
        </div>
    </div>

    <script>
        // Elemen DOM
        const uploadBox = document.getElementById('uploadBox');
        const fotoInput = document.getElementById('foto_kondisi');
        const previewImage = document.getElementById('previewImage');
        const submitBtn = document.getElementById('submitBtn');
        const returnForm = document.getElementById('returnForm');

        // Upload box click handler
        uploadBox.addEventListener('click', () => {
            fotoInput.click();
        });

        // Drag and drop functionality
        uploadBox.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadBox.classList.add('dragover');
        });

        uploadBox.addEventListener('dragleave', () => {
            uploadBox.classList.remove('dragover');
        });

        uploadBox.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadBox.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                fotoInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        // File input change handler
        fotoInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        // Handle file selection
        function handleFileSelect(file) {
            // Validasi ukuran file
            if (file.size > 2 * 1024 * 1024) {
                alert('❌ Ukuran file maksimal 2MB');
                fotoInput.value = '';
                return;
            }

            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                alert('❌ Hanya file gambar (JPEG, PNG) yang diizinkan');
                fotoInput.value = '';
                return;
            }

            // Preview gambar
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                previewImage.classList.remove('d-none');
                
                // Update upload box text
                uploadBox.querySelector('.upload-text').textContent = file.name;
                uploadBox.querySelector('.upload-hint').textContent = 'File terpilih, klik untuk mengganti';
            };
            reader.readAsDataURL(file);
        }

        // Form validation and loading state
        returnForm.addEventListener('submit', function(e) {
            const kondisiBarang = document.getElementById('kondisi_barang').value;
            const fotoKondisi = document.getElementById('foto_kondisi').files.length;
            
            if (!kondisiBarang) {
                e.preventDefault();
                alert('❌ Silakan pilih kondisi barang');
                return false;
            }
            
            if (!fotoKondisi) {
                e.preventDefault();
                alert('❌ Silakan upload foto kondisi laptop');
                return false;
            }
            
            // Add loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            
            // Show confirmation for damaged conditions
            if (kondisiBarang !== 'baik') {
                const confirmed = confirm('⚠️ Anda memilih kondisi "rusak". Pastikan Anda telah melaporkan kerusakan dengan jujur. Lanjutkan?');
                if (!confirmed) {
                    e.preventDefault();
                    submitBtn.classList.remove('btn-loading');
                    submitBtn.disabled = false;
                    return false;
                }
            }
        });

        // Ensure video plays
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.querySelector('.background-video');
            video.play().catch(function(error) {
                console.log('Video autoplay failed:', error);
            });
        });

        // Auto-focus on condition select
        document.getElementById('kondisi_barang').focus();
    </script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>