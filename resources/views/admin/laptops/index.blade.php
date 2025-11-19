@extends('layouts.app')

@section('title', 'Manajemen Laptop')

@section('content')
<div class="container my-4">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('laptops.index') }}">Laptops</a></li>
        </ul>
    </div>
    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Laptop</h1>

        <!-- Tombol Tambah + Filter -->
        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('laptops.index') }}" class="d-flex" style="gap: 0.5rem;">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                    placeholder="Cari laptop (nama/kode)">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            </form>
            <!-- Filter Brand -->
            <form method="GET" action="{{ route('laptops.index') }}" class="d-flex">
                <select name="brand" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Brand</option>
                    @foreach ($brands as $brand)
                    <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                        {{ $brand }}
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Reset filter -->
            @if (request('brand'))
            <a href="{{ route('laptops.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif

            <!-- Tambah Laptop -->
            <a href="{{ route('laptops.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>
    </div>
    <h2 class="h3 mb-4">Daftar Laptop</h2>

    <!-- Tabel Data Laptop -->
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Brand</th>
                    <th>Spesifikasi</th>
                    <th>Stok</th>
                    <th>Harga/Hari</th>
                    <th>Harga Asli</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laptops as $laptop)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $laptop->code }}</td>
                    <td>
                        @php
                        // Karena photo_path sudah array (dari casting), tidak perlu json_decode
                        $photos = $laptop->photo_path ?? [];
                        $firstPhoto = is_array($photos) && count($photos) > 0 ? $photos[0] : null;
                        @endphp

                        @if ($firstPhoto)
                        <img src="{{ asset('uploads/' . $firstPhoto) }}" class="rounded"
                            style="width:40px; height:40px; object-fit:cover;">
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-medium">{{ $laptop->name }}</td>
                    <td>{{ $laptop->brand ?? '-' }}</td>
                    <td class="text-start" style="max-width: 200px;">
                        @if(is_array($laptop->spec))
                            @foreach($laptop->spec as $key => $value)
                                @if(!empty($value))
                                    <div class="text-sm">
                                        <strong>{{ ucfirst($key) }}:</strong> {{ $value }}
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($laptop->stock > 0)
                        <span class="badge bg-success">{{ $laptop->stock }}</span>
                        @else
                        <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($laptop->price_per_day, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($laptop->harga_asli ?? 0, 0, ',', '.') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <!-- Edit -->
                            <a href="{{ route('laptops.edit', $laptop->id) }}" class="btn btn-sm btn-primary me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('laptops.destroy', $laptop->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin hapus?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada data laptop</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $laptops->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection