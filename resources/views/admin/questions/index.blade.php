@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Questions</a></li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Pertanyaan</h1>
    </div>

    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Pesan</th>
                <th>Status</th>
                <th>Balasan Admin</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($questions as $q)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $q->name }}</td>
                <td>{{ $q->email }}</td>
                <td>{{ $q->subject }}</td>
                <td>{{ Str::limit($q->message, 50) }}</td>

                {{-- Status --}}
                <td>
                    @if($q->status === 'Sudah Dibalas')
                        <span class="badge bg-success">{{ $q->status }}</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $q->status }}</span>
                    @endif
                </td>

                {{-- Balasan Admin --}}
                <td>
                    @if($q->reply_message)
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $q->id }}">
                            <i class="bi bi-chat-text"></i> Lihat Balasan
                        </button>
                    @else
                        <span class="text-muted">Belum ada</span>
                    @endif
                </td>

                <td>{{ $q->created_at->format('d M Y H:i') }}</td>

                {{-- Aksi --}}
                <td class="d-flex justify-content-center gap-2">
                    {{-- Tombol Balas --}}
                    @if(!$q->reply_message)
                        <button class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#replyModalForm{{ $q->id }}">
                            <i class="bi bi-envelope-fill"></i> Balas
                        </button>
                    @endif

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('questions.destroy', $q->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus pertanyaan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>

            {{-- Modal lihat balasan --}}
            @if($q->reply_message)
            <div class="modal fade" id="replyModal{{ $q->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $q->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Balasan dari Admin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-start">
                            <p><strong>Subject:</strong> {{ $q->subject }}</p>
                            <p><strong>Pertanyaan:</strong> {{ $q->message }}</p>
                            <hr>
                            <p><strong>Balasan Admin:</strong></p>
                            <div class="bg-light p-3 rounded border">
                                {!! nl2br(e($q->reply_message)) !!}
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
            @if(!$q->reply_message)
            <div class="modal fade" id="replyModalForm{{ $q->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $q->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('questions.reply', $q->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Balas Pertanyaan - {{ $q->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p><strong>Subject:</strong> {{ $q->subject }}</p>
                                <p><strong>Pertanyaan:</strong> {{ $q->message }}</p>
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label">Isi Balasan:</label>
                                    <textarea name="reply_message" class="form-control" rows="5"
                                        placeholder="Tulis balasan untuk {{ $q->name }} di sini..."></textarea>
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

            @endforeach
        </tbody>
    </table>
</div>
@endsection
