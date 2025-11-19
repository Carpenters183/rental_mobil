@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.ratings.index') }}">Ratings</a></li>
            <li class="breadcrumb-item">Detail Rating</li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Detail Rating & Ulasan</h1>
        <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Informasi User</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Nama:</strong> {{ $rating->user->name }}</p>
                    <p class="mb-2"><strong>Email:</strong> {{ $rating->user->email }}</p>
                    <p class="mb-0"><strong>Telepon:</strong> {{ $rating->hp }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Informasi Laptop</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Nama Laptop:</strong> {{ $rating->laptop->name }}</p>
                    <p class="mb-2"><strong>Brand:</strong> {{ ucfirst($rating->laptop->brand) }}</p>
                    <p class="mb-0"><strong>Kode:</strong> {{ $rating->laptop->code }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Rating & Ulasan User</h6>
                </div>
                <div class="card-body">
                    <div class="rating-stars mb-3">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $rating->rating)
                                <i class="bi bi-star-fill text-warning" style="font-size: 1.5rem;"></i>
                            @else
                                <i class="bi bi-star text-secondary" style="font-size: 1.5rem;"></i>
                            @endif
                        @endfor
                        <span class="ms-2 fs-6">({{ $rating->rating }}/5)</span>
                    </div>
                    <div class="alert alert-light border">
                        <p class="mb-0 fst-italic">"{{ $rating->komentar }}"</p>
                    </div>
                    <small class="text-muted">
                        Dikirim pada: {{ $rating->updated_at->format('d F Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    @if($rating->admin_reply_rating)
        <div class="row">
            <div class="col-12">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0 text-white">Balasan Admin</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $rating->admin_reply_rating }}</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <small class="text-muted">
                            Dibalas pada: {{ $rating->updated_at->format('d F Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Balas Rating</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.ratings.reply', $rating->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Isi Balasan:</label>
                                <textarea name="admin_reply_rating" class="form-control" 
                                        rows="5" placeholder="Tulis balasan untuk rating ini..." 
                                        required></textarea>
                                <div class="form-text">
                                    Balasan Anda akan ditampilkan kepada user sebagai tanggapan atas ulasan mereka.
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Kirim Balasan
                                </button>
                                <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.rating-stars {
    display: inline-flex;
    align-items: center;
    gap: 2px;
}
.card-header {
    border-bottom: 1px solid #dee2e6;
}
</style>
@endsection