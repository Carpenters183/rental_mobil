@extends('layouts.app')

@section('title', 'Tambah Laptop')

@section('content')
<div class="container my-4">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laptops.index') }}">Laptop</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Laptop</li>
        </ul>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white text-black">
            <h4 class="mb-0"><i class="bi bi-laptop me-2"></i> Tambah Laptop</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('laptops.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Nama Laptop -->
                <div class="mb-3">
                    <label class="form-label">Nama Laptop <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama laptop" required>
                </div>

                <!-- Merek -->
                <div class="mb-3">
                    <label class="form-label">Merek <span class="text-danger">*</span></label>
                    <select name="brand" class="form-control" required>
                        <option value="">-- Pilih Merek --</option>
                        <option value="msi">MSI</option>
                        <option value="dell">Dell</option>
                        <option value="asus">Asus</option>
                        <option value="macbook">MacBook</option>
                        <option value="acer">Acer</option>
                        <option value="lenovo">Lenovo</option>
                    </select>
                </div>

                <!-- Harga Sewa Per Hari -->
                <div class="mb-3">
                    <label class="form-label">Harga Sewa (per hari) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" step="0.01" name="price_per_day" class="form-control" placeholder="0" required>
                    </div>
                </div>

                <!-- Harga Asli -->
                <div class="mb-3">
                    <label class="form-label">Harga Asli</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" step="0.01" name="harga_asli" class="form-control" placeholder="0">
                    </div>
                </div>

                <!-- Stok -->
                <div class="mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control" placeholder="Jumlah stok tersedia" required>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan deskripsi laptop"></textarea>
                </div>

                <!-- Spesifikasi -->
                <div class="mb-3">
                    <label class="form-label">Spesifikasi Laptop</label>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input type="text" name="spec[processor]" class="form-control" placeholder="Prosesor">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="spec[ram]" class="form-control" placeholder="RAM">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="spec[vga]" class="form-control" placeholder="VGA">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="spec[storage]" class="form-control" placeholder="Storage">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="spec[others]" class="form-control" placeholder="Lainnya">
                        </div>
                    </div>
                </div>


                <!-- Foto -->
                <div class="mb-3">
                    <label class="form-label">Foto (bisa lebih dari satu)</label>
                    <input type="file" name="photos[]" class="form-control" id="photoInput" multiple accept="image/*">
                    <small class="form-text text-muted">Format: JPG, PNG, GIF (maks 2MB per file)</small>
                </div>

                <!-- Preview Foto -->
                <div id="previewContainer" class="d-flex flex-wrap gap-3 mt-3"></div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('laptops.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Tambahkan ini di bawah sebelum </form> -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('photoInput');
        const previewContainer = document.getElementById('previewContainer');
        let selectedFiles = [];

        input.addEventListener('change', function(e) {
            // Tambahkan file baru ke daftar lama
            const newFiles = Array.from(e.target.files);
            selectedFiles = selectedFiles.concat(newFiles);

            // Kosongkan input agar bisa upload lagi file sama jika mau
            input.value = '';

            renderPreviews();
        });

        function renderPreviews() {
            previewContainer.innerHTML = '';
            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('position-relative');
                    wrapper.style.width = '120px';
                    wrapper.style.height = '120px';
                    wrapper.innerHTML = `
                    <img src="${event.target.result}" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle remove-photo" data-index="${index}" style="transform: translate(30%, -30%);">&times;</button>
                `;
                    previewContainer.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        // Hapus foto yang tidak jadi dipakai
        previewContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-photo')) {
                const index = e.target.getAttribute('data-index');
                selectedFiles.splice(index, 1);
                renderPreviews();
            }
        });

        // Pastikan semua file yang terpilih dikirim saat submit
        const form = input.closest('form');
        form.addEventListener('submit', function(e) {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            input.files = dataTransfer.files;
        });
    });
</script>
@endpush

@endsection