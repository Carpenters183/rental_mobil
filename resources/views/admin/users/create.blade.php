@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="container my-4">
    <!-- Page Header / Breadcrumb -->
    <div class="page-header mb-4">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="mb-0">Tambah User Baru</h5>
                    </div>
                </div>
                <div class="col-md-12">
                    <ul class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
                        <li class="breadcrumb-item" aria-current="page">Tambah User</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-black">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i> Form Edit User
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <!-- Nama -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    <small class="form-text text-muted">Masukkan nama lengkap user</small>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                                    <small class="form-text text-muted">Masukkan email user</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <div class="input-group search-form">
                                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                        <span class="input-group-text bg-transparent"><i class="ph ph-lock-key"></i></span>
                                    </div>
                                    <small class="form-text text-muted">Masukkan password user</small>
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Role <span class="text-danger">*</span></label>
                                    <select name="role" class="form-select" required>
                                        <option value="" selected disabled>Pilih Role</option>
                                        <option value="admin">Admin</option>
                                        <option value="petugas">Petugas</option>
                                    </select>
                                    <small class="form-text text-muted">Pilih role user</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Foto Profil -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Foto Profil</label>
                                    <div class="mb-2">
                                        <img id="previewFoto" src="#" alt="Preview Foto" class="img-thumbnail d-none" style="max-width: 120px;">
                                    </div>
                                    <div class="input-group">
                                        <input type="file" name="photo" id="photoInput" class="form-control">
                                    </div>
                                    <small class="form-text text-muted">Format: JPG, PNG, GIF (Maks: 2MB)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left-circle"></i> Kembali
                            </a>
                            <button type="submit" class="btn bg-gray-900 btn-success">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Foto Script -->
<script>
    const photoInput = document.getElementById('photoInput');
    const previewFoto = document.getElementById('previewFoto');

    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewFoto.src = e.target.result;
                previewFoto.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
