@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="container my-4">
    <!-- Page Header / Breadcrumb -->
    <div class="page-header mb-4">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="mb-0">Edit User</h5>
                    </div>
                </div>
                <div class="col-md-12">
                    <ul class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
                        <li class="breadcrumb-item" aria-current="page">Edit User</li>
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
                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Nama -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ $user->name }}" 
                                           class="form-control" placeholder="Masukkan nama lengkap" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ $user->email }}" 
                                           class="form-control" placeholder="Masukkan email" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Role -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Role <span class="text-danger">*</span></label>
                                    <select name="role" class="form-select" required>
                                        <option value="admin" {{ $user->role=='admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="penyewa" {{ $user->role=='penyewa' ? 'selected' : '' }}>Penyewa</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Foto Profil -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Foto Profil</label>
                                    <div class="mb-2">
                                        <img id="previewFoto" src="{{ $user->foto ? asset('uploads/'.$user->foto) : '#' }}" 
                                             class="img-thumbnail" style="max-width: 120px;" 
                                             {{ $user->foto ? '' : 'class=d-none' }} alt="Preview Foto">
                                    </div>
                                    <div class="input-group">
                                        <input type="file" name="foto" id="photoInput" class="form-control" accept="image/*">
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
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Update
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
