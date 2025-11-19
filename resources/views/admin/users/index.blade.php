@extends('layouts.app')

@section('title', 'Manajemen Users')

@section('content')
    <div class="container my-4">
        <div class="col-md-12">
            <ul class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
            </ul>
        </div>
        <!-- Header + Tombol Tambah -->
        <div class="bg-white shadow-sm p-3 rounded mb-3 d-flex justify-content-between align-items-center">
            <h1 class="h4 text-dark mb-0">Data Users</h1>

            {{-- <a href="{{ route('users.create') }}" class="btn btn-sm btn-success">
                <i class="bi bi-plus-circle"></i> Tambah User
            </a> --}}
        </div>
        <h2 class="h3 mb-4">Daftar Users</h2>

        <!-- Tabel Data Users -->
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @if ($user->id != Auth::id())
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    @if ($user->foto)
                                        <img src="{{ asset('uploads/' . $user->foto) }}" class="rounded-circle"
                                            style="width:40px; height:40px; object-fit:cover;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="fw-medium">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span
                                        class="badge 
                                @if ($user->role == 'admin') bg-primary
                                @elseif($user->role == 'petugas') bg-info
                                @else bg-secondary @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary me-1">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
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
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->

    </div>
@endsection
