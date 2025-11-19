@extends('layouts.app')

@section('title', 'Edit Laptop')

@section('content')
<div class="container my-4">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laptops.index') }}">Laptop</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Laptop</li>
        </ul>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white text-black">
            <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Edit Laptop</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('laptops.update', $laptop->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Kode Laptop -->
                <div class="mb-3">
                    <label class="form-label">Kode Laptop</label>
                    <input type="text" name="code" value="{{ $laptop->code }}" class="form-control" readonly>
                </div>

                <!-- Nama Laptop -->
                <div class="mb-3">
                    <label class="form-label">Nama Laptop <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ $laptop->name }}" class="form-control" required>
                </div>

                <!-- Merek -->
                <div class="mb-3">
                    <label class="form-label">Merek</label>
                    <select name="brand" class="form-select" required>
                        <option value="">-- Pilih Merek --</option>
                        <option value="msi" {{ $laptop->brand == 'msi' ? 'selected' : '' }}>MSI</option>
                        <option value="dell" {{ $laptop->brand == 'dell' ? 'selected' : '' }}>Dell</option>
                        <option value="asus" {{ $laptop->brand == 'asus' ? 'selected' : '' }}>Asus</option>
                        <option value="macbook" {{ $laptop->brand == 'macbook' ? 'selected' : '' }}>MacBook</option>
                        <option value="acer" {{ $laptop->brand == 'acer' ? 'selected' : '' }}>Acer</option>
                        <option value="lenovo" {{ $laptop->brand == 'lenovo' ? 'selected' : '' }}>Lenovo</option>
                    </select>
                </div>

                <!-- Harga & Stok -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Harga Sewa / Hari</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="price_per_day" value="{{ $laptop->price_per_day }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga Asli</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga_asli" value="{{ $laptop->harga_asli }}" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" value="{{ $laptop->stock }}" class="form-control" required>
                </div>

                <!-- Deskripsi -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4">{{ $laptop->deskripsi }}</textarea>
                </div>

                <!-- Spesifikasi -->
                @php
                    $specs = $laptop->spec ?? [];
                @endphp
                <div class="mb-3">
                    <label class="form-label">Spesifikasi</label>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="spec[processor]" value="{{ $specs['processor'] ?? '' }}" class="form-control" placeholder="Prosesor" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="spec[ram]" value="{{ $specs['ram'] ?? '' }}" class="form-control" placeholder="RAM" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="spec[vga]" value="{{ $specs['vga'] ?? '' }}" class="form-control" placeholder="VGA" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="spec[storage]" value="{{ $specs['storage'] ?? '' }}" class="form-control" placeholder="Storage" required>
                        </div>
                        <div class="col-md-12">
                            <input type="text" name="spec[others]" value="{{ $specs['others'] ?? '' }}" class="form-control" placeholder="Lainnya (opsional)">
                        </div>
                    </div>
                </div>

                <!-- Foto Laptop -->
                <div class="mb-3">
                    <label class="form-label">Foto Laptop</label>
                    @php
                        $photos = $laptop->photo_path ?? [];
                    @endphp

                    <div id="existingPhotos" class="d-flex flex-wrap gap-3 mb-3">
                        @if(is_array($photos) && count($photos) > 0)
                            @foreach ($photos as $index => $photo)
                                <div class="position-relative photo-item" style="width:120px; height:120px;">
                                    <img src="{{ asset('uploads/' . $photo) }}" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-photo"
                                        style="border-radius:50%; transform:translate(30%,-30%); width:25px; height:25px; padding:0;"
                                        data-index="{{ $index }}">×</button>
                                    <input type="hidden" name="existing_photos[]" value="{{ $photo }}">
                                </div>
                            @endforeach
                        @else
                            <div class="text-muted">Tidak ada foto</div>
                        @endif
                    </div>

                    <!-- Upload baru -->
                    <input type="file" id="photoInput" name="photos[]" class="form-control" multiple accept="image/*">
                    <small class="form-text text-muted">Bisa upload lebih dari satu foto. Maksimal 2MB per foto.</small>

                    <!-- Preview foto baru -->
                    <div id="previewContainer" class="d-flex flex-wrap gap-3 mt-3"></div>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('laptops.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const photoInput = document.getElementById('photoInput');
    const previewContainer = document.getElementById('previewContainer');
    let files = [];

    // Preview foto baru
    photoInput.addEventListener('change', e => {
        const newFiles = Array.from(e.target.files);
        files = [...files, ...newFiles];
        updatePreview();
    });

    function updatePreview() {
        previewContainer.innerHTML = '';
        files.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.className = 'position-relative';
                div.style.width = '120px';
                div.style.height = '120px';
                div.innerHTML = `
                    <img src="${e.target.result}" class="rounded border shadow-sm"
                        style="width:120px; height:120px; object-fit:cover;">
                    <button type="button"
                        class="btn btn-danger btn-sm position-absolute top-0 end-0 p-1 remove-new"
                        style="border-radius:50%; transform:translate(30%,-30%); width:25px; height:25px;"
                        title="Hapus Foto"
                        data-index="${index}">
                        ×
                    </button>
                `;
                previewContainer.appendChild(div);

                div.querySelector('.remove-new').addEventListener('click', function() {
                    const removeIndex = parseInt(this.getAttribute('data-index'));
                    files.splice(removeIndex, 1);
                    updateInputFiles();
                    updatePreview();
                });
            };
            reader.readAsDataURL(file);
        });
    }

    function updateInputFiles() {
        const dt = new DataTransfer();
        files.forEach(f => dt.items.add(f));
        photoInput.files = dt.files;
    }

    // Hapus foto lama
    document.querySelectorAll('.remove-photo').forEach(btn => {
        btn.addEventListener('click', function() {
            const container = this.closest('.photo-item');
            const photoIndex = this.getAttribute('data-index');

            if(confirm('Yakin ingin menghapus foto ini?')) {
                fetch(`/laptops/{{ $laptop->id }}/photos/delete/${photoIndex}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        container.remove();
                        alert('Foto berhasil dihapus!');
                    } else {
                        alert('Gagal menghapus foto');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus foto.');
                });
            }
        });
    });
});
</script>
@endpush
@endsection