<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setting Profil | SEWAQU</title>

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

        .profile-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 800px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            margin: 20px;
        }

        .profile-header {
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

        .profile-title {
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            font-size: 1.75rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
        }

        .profile-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.3);
        }

        .photo-section {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 1.75rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .current-photo {
            text-align: center;
            margin-bottom: 1rem;
        }

        .current-photo-label {
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
            display: block;
            font-size: 0.95rem;
        }

        .profile-image {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .photo-actions {
            margin-top: 1rem;
            display: flex;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-delete-photo {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-delete-photo:hover {
            background: rgba(239, 68, 68, 0.3);
            transform: translateY(-1px);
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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 2rem;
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

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: white;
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
        }

        .preview-container {
            text-align: center;
            margin-top: 1rem;
        }

        .preview-image {
            width: 70px;
            height: 70px;
            border-radius: 50%;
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
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.3);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.3);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .profile-card {
                padding: 2rem 1.5rem;
                margin: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .photo-section {
                padding: 1.5rem;
            }
            
            .photo-actions {
                flex-direction: column;
                align-items: center;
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

        .profile-card {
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

        /* Modal styles */
        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body>
    <!-- Background Video -->
    <video autoplay muted loop playsinline class="background-video">
        <source src="{{ asset('assets/img/asus-rog.3840x2160.mp4') }}" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <div class="profile-card">
        <div class="profile-header">
            <img src="{{ asset('images/logo3.png') }}" alt="SEWAQU" class="logo">
            <h1 class="profile-title">Setting Profil</h1>
            <p class="profile-subtitle">Kelola informasi profil Anda</p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')

            {{-- Section Foto --}}
            <div class="photo-section">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="current-photo">
                            <span class="current-photo-label">
                                <i class="fas fa-user-circle me-2"></i>Foto Saat Ini
                            </span>
                            @if ($user->foto)
                                <img src="{{ asset('uploads/' . $user->foto) }}" alt="Foto Profil" class="profile-image" id="currentProfileImage">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff&size=90&font-size=0.4&bold=true" 
                                     alt="Avatar Default" class="profile-image" id="currentProfileImage">
                            @endif
                            
                            {{-- Tombol Hapus Foto --}}
                            @if ($user->foto)
                                <div class="photo-actions">
                                    <button type="button" class="btn-delete-photo" data-bs-toggle="modal" data-bs-target="#deletePhotoModal">
                                        <i class="fas fa-trash me-1"></i>Hapus Foto
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">
                            <i class="fas fa-camera me-2"></i>Foto Profil Baru
                        </label>
                        <div class="upload-box" id="uploadBox">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Klik atau seret file di sini</div>
                            <div class="upload-hint">JPG, PNG, GIF (Maks. 2MB)</div>
                            <input type="file" name="foto" id="fotoInput" class="d-none" accept="image/*">
                        </div>
                        
                        {{-- Preview Foto Baru --}}
                        <div class="preview-container">
                            <img id="previewFoto" src="#" alt="Preview Foto" class="preview-image d-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Profil - Layout 2 Kolom --}}
            <div class="form-grid">
                {{-- Nama --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user me-2"></i>Nama Lengkap
                    </label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" 
                           placeholder="Masukkan nama lengkap" required>
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope me-2"></i>Alamat Email
                    </label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" 
                           placeholder="email@contoh.com" required>
                </div>

                {{-- Password Baru --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock me-2"></i>Password Baru
                    </label>
                    <div class="position-relative">
                        <input type="password" name="password" class="form-control" 
                               placeholder="Password baru (opsional)" id="passwordInput">
                        <button type="button" class="password-toggle" onclick="togglePassword('passwordInput')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock me-2"></i>Konfirmasi Password
                    </label>
                    <div class="position-relative">
                        <input type="password" name="password_confirmation" class="form-control" 
                               placeholder="Ulangi password baru" id="confirmPasswordInput">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPasswordInput')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary flex-fill" id="submitBtn">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary flex-fill">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </form>
    </div>

    <!-- Modal Konfirmasi Hapus Foto -->
    <div class="modal fade" id="deletePhotoModal" tabindex="-1" aria-labelledby="deletePhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deletePhotoModalLabel">
                        <i class="fas fa-trash text-danger me-2"></i>Hapus Foto Profil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus foto profil?</p>
                    <p class="text-muted small">Foto akan dihapus secara permanen dan tidak dapat dikembalikan.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <form action="{{ route('profile.delete-photo') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Elemen DOM
        const uploadBox = document.getElementById('uploadBox');
        const fotoInput = document.getElementById('fotoInput');
        const previewFoto = document.getElementById('previewFoto');
        const submitBtn = document.getElementById('submitBtn');
        const currentProfileImage = document.getElementById('currentProfileImage');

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
                showAlert('❌ Ukuran file maksimal 2MB', 'danger');
                fotoInput.value = '';
                return;
            }

            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                showAlert('❌ Hanya file gambar (JPEG, PNG, GIF) yang diizinkan', 'danger');
                fotoInput.value = '';
                return;
            }

            // Preview gambar
            const reader = new FileReader();
            reader.onload = (e) => {
                previewFoto.src = e.target.result;
                previewFoto.classList.remove('d-none');
                
                // Update upload box text
                uploadBox.querySelector('.upload-text').textContent = file.name;
                uploadBox.querySelector('.upload-hint').textContent = 'File terpilih, klik untuk mengganti';
                
                showAlert('✅ Foto berhasil dipilih! Klik "Simpan Perubahan" untuk mengupload.', 'success');
            };
            reader.readAsDataURL(file);
        }

        // Toggle password visibility
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation and loading state
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            const password = document.getElementById('passwordInput').value;
            const confirmPassword = document.getElementById('confirmPasswordInput').value;
            
            if (password && password !== confirmPassword) {
                e.preventDefault();
                showAlert('❌ Password dan konfirmasi password tidak cocok', 'danger');
                return false;
            }
            
            // Add loading state
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
        });

        // Show alert function
        function showAlert(message, type) {
            // Remove existing alerts
            const existingAlerts = document.querySelectorAll('.alert-dismissible');
            existingAlerts.forEach(alert => alert.remove());

            // Create new alert
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
            `;
            
            // Insert after profile header
            const profileHeader = document.querySelector('.profile-header');
            profileHeader.parentNode.insertBefore(alertDiv, profileHeader.nextSibling);
        }

        // Ensure video plays
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.querySelector('.background-video');
            video.play().catch(function(error) {
                console.log('Video autoplay failed:', error);
            });
        });

        // Auto close modal after successful deletion
        @if (session('success') && str_contains(session('success'), 'Foto profil berhasil dihapus'))
            document.addEventListener('DOMContentLoaded', function() {
                const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deletePhotoModal'));
                if (deleteModal) {
                    deleteModal.hide();
                }
            });
        @endif
    </script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>