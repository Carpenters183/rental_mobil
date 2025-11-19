@extends('layouts.app')

@section('content')
<div class="container">
    <div class="col-md-12">
        <ul class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Laporan Pengguna</li>
        </ul>
    </div>

    <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
        <h1 class="h4 text-dark mb-0">Data Laporan Pengguna</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover align-middle text-center">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Penyewa</th>
                <th>Laptop</th>
                <th>ID Transaksi</th>
                <th>Subjek</th>
                <th>Pesan</th>
                <th>Status</th>
                <th>Balasan Admin</th>
                <th>Foto</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($r->transaction)
                        {{ $r->transaction->nama }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($r->transaction && $r->transaction->laptop)
                        {{ $r->transaction->laptop->name }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                
                {{-- ID Transaksi --}}
                <td>
                    @if($r->transaction_id)
                        <span class="badge bg-primary">TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                
                <td>{{ $r->subject }}</td>
                <td>{{ Str::limit($r->message, 50) }}</td>

                {{-- Status --}}
                <td>
                    @if($r->status === 'Dibalas Admin')
                        <span class="badge bg-success">{{ $r->status }}</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $r->status }}</span>
                    @endif
                </td>

                {{-- Balasan Admin --}}
                <td>
                    @if($r->admin_reply)
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#replyModal{{ $r->id }}">
                            <i class="bi bi-chat-text"></i> Lihat Balasan
                        </button>
                    @else
                        <span class="text-muted">Belum ada</span>
                    @endif
                </td>

                {{-- Foto --}}
                <td>
                    @if($r->image)
                        <a href="{{ asset('storage/' . $r->image) }}" target="_blank">Lihat</a>
                    @else
                        -
                    @endif
                </td>

                <td>{{ $r->created_at->format('d M Y H:i') }}</td>

                {{-- Aksi --}}
                <td class="d-flex justify-content-center gap-2">
                    {{-- Tombol Balas --}}
                    @if(!$r->admin_reply)
                        <button class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#replyModalForm{{ $r->id }}">
                            <i class="bi bi-envelope-fill"></i> Balas
                        </button>
                    @endif

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('admin.reports.destroy', $r->id) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>

            {{-- Modal lihat balasan --}}
            @if($r->admin_reply)
            <div class="modal fade" id="replyModal{{ $r->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $r->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Balasan dari Admin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-start">
                            <p><strong>Nama Penyewa:</strong> 
                                @if($r->transaction)
                                    {{ $r->transaction->nama }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                            <p><strong>Laptop:</strong> 
                                @if($r->transaction && $r->transaction->laptop)
                                    {{ $r->transaction->laptop->name }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </p>
                            <p><strong>Subjek:</strong> {{ $r->subject }}</p>
                            <p><strong>Pesan:</strong> {{ $r->message }}</p>
                            @if($r->transaction_id)
                                <p><strong>ID Transaksi:</strong> TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</p>
                            @endif
                            <hr>
                            <p><strong>Balasan Admin:</strong></p>
                            <div class="bg-light p-3 rounded border">
                                {!! nl2br(e($r->admin_reply)) !!}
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
            @if(!$r->admin_reply)
            <div class="modal fade" id="replyModalForm{{ $r->id }}" tabindex="-1" aria-labelledby="replyModalFormLabel{{ $r->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('admin.reports.reply', $r->id) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Balas Laporan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-start">
                                <p><strong>Nama Penyewa:</strong> 
                                    @if($r->transaction)
                                        {{ $r->transaction->nama }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                                <p><strong>Laptop:</strong> 
                                    @if($r->transaction && $r->transaction->laptop)
                                        {{ $r->transaction->laptop->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </p>
                                <p><strong>Subjek:</strong> {{ $r->subject }}</p>
                                <p><strong>Pesan:</strong> {{ $r->message }}</p>
                                @if($r->transaction_id)
                                    <p><strong>ID Transaksi:</strong> TRX{{ str_pad($r->transaction_id, 3, '0', STR_PAD_LEFT) }}</p>
                                @endif
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label">Isi Balasan:</label>
                                    <textarea name="reply_message" class="form-control" rows="5"
                                        placeholder="Tulis balasan untuk penyewa di sini..."></textarea>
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