@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Ratings</a></li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Ratings & Ulasan</h1>
        <div class="filter-section">
            <form method="GET" class="d-flex gap-2">
                <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Semua Rating</option>
                    <option value="unreplied" {{ request('filter') == 'unreplied' ? 'selected' : '' }}>Belum Dibalas</option>
                    <option value="replied" {{ request('filter') == 'replied' ? 'selected' : '' }}>Sudah Dibalas</option>
                </select>
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Laptop</th>
                <th>Rating</th>
                <th>Ulasan</th>
                <th>Status</th>
                <th>Balasan Admin</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ratings as $rating)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $rating->user->name }}</td>
                <td>{{ $rating->laptop->name }}</td>
                
                {{-- Rating Stars --}}
                <td>
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $rating->rating)
                                <i class="bi bi-star-fill text-warning"></i>
                            @else
                                <i class="bi bi-star text-secondary"></i>
                            @endif
                        @endfor
                        <small class="text-muted ms-1">({{ $rating->rating }}/5)</small>
                    </div>
                </td>

                {{-- Ulasan --}}
                <td>
                    <span title="{{ $rating->komentar }}">
                        {{ Str::limit($rating->komentar, 50) }}
                    </span>
                </td>

                {{-- Status --}}
                <td>
                    @if($rating->admin_reply_rating)
                        <span class="badge bg-success">Sudah Dibalas</span>
                    @else
                        <span class="badge bg-warning text-dark">Belum Dibalas</span>
                    @endif
                </td>

                {{-- Balasan Admin --}}
                <td>
                    @if($rating->admin_reply_rating)
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $rating->id }}">
                            <i class="bi bi-chat-text"></i> Lihat Balasan
                        </button>
                    @else
                        <span class="text-muted">Belum ada</span>
                    @endif
                </td>

                <td>{{ $rating->updated_at->format('d M Y H:i') }}</td>
                {{-- Aksi --}}
                <td class="d-flex justify-content-center gap-2">
                    {{-- Tombol Balas --}}
                     @if(!$rating->admin_reply_rating)
                        <button class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#replyModalForm{{ $rating->id }}">
                            <i class="bi bi-envelope-fill"></i> Balas
                        </button>
                    @endif

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('admin.ratings.destroy', $rating->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus rating ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </td>
                </td>
            </tr>

            {{-- Modal lihat balasan --}}
            @if($rating->admin_reply_rating)
            <div class="modal fade" id="replyModal{{ $rating->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $rating->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Balasan dari Admin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-start">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p><strong>User:</strong> {{ $rating->user->name }}</p>
                                    <p><strong>Laptop:</strong> {{ $rating->laptop->name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Rating:</strong> 
                                        <span class="rating-stars">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $rating->rating)
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                @else
                                                    <i class="bi bi-star text-secondary"></i>
                                                @endif
                                            @endfor
                                            ({{ $rating->rating }}/5)
                                        </span>
                                    </p>
                                </div>
                            </div>
                            
                            <p><strong>Ulasan User:</strong></p>
                            <div class="bg-light p-3 rounded border mb-3">
                                <p class="mb-0 fst-italic">"{{ $rating->komentar }}"</p>
                            </div>
                            
                            <hr>
                            <p><strong>Balasan Admin:</strong></p>
                            <div class="bg-success text-white p-3 rounded border">
                                {!! nl2br(e($rating->admin_reply_rating)) !!}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Modal form balas --}}
            @if(!$rating->admin_reply_rating)
            <div class="modal fade" id="replyModalForm{{ $rating->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $rating->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('admin.ratings.reply', $rating->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Balas Rating - {{ $rating->user->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>User:</strong> {{ $rating->user->name }}</p>
                                        <p><strong>Laptop:</strong> {{ $rating->laptop->name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Rating:</strong> 
                                            <span class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $rating->rating)
                                                        <i class="bi bi-star-fill text-warning"></i>
                                                    @else
                                                        <i class="bi bi-star text-secondary"></i>
                                                    @endif
                                                @endfor
                                                ({{ $rating->rating }}/5)
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                
                                <p><strong>Ulasan User:</strong></p>
                                <div class="bg-light p-3 rounded border mb-3">
                                    <p class="mb-0 fst-italic">"{{ $rating->komentar }}"</p>
                                </div>
                                
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label">Isi Balasan:</label>
                                    <textarea name="admin_reply_rating" class="form-control" rows="5"
                                        placeholder="Tulis balasan untuk {{ $rating->user->name }} di sini..." required></textarea>
                                    <div class="form-text">
                                        Balasan Anda akan ditampilkan kepada user sebagai tanggapan atas ulasan mereka.
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary">Kirim Balasan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            @empty
            <tr>
                <td colspan="9" class="text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-star" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Belum ada ratings</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.rating-stars {
    display: inline-flex;
    align-items: center;
    gap: 2px;
}
.badge {
    font-size: 0.75rem;
}
</style>
@endsection