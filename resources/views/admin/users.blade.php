@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna — EVENT.KITA')
@section('role_label', 'Portal Administrator')
@section('page_title', 'Manajemen Pengguna & Peran')

@section('sidebar_menu')
    @include('admin.sidebar')
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success rounded-4 mb-4 animate-fade-up">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger rounded-4 mb-4 animate-fade-up">{{ session('error') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4 animate-fade-up">
    <form method="GET" action="{{ route('admin.users') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Cari nama, email, atau NIM...">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="all">Semua Peran</option>
                <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="panitia" {{ request('role') === 'panitia' ? 'selected' : '' }}>Panitia</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-ek-primary w-100">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Email & NIM/Organisasi</th>
                    <th>Peran (Role)</th>
                    <th>Status</th>
                    <th>Ubah Peran / Status</th>
                </tr>
            </thead>
            <tbody class="small">
                @foreach($users as $u)
                <tr>
                    <td class="fw-bold">{{ $u->name }}</td>
                    <td>
                        <div>{{ $u->email }}</div>
                        <small class="text-muted">{{ $u->nim ?? $u->organization ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $u->role === 'admin' ? 'bg-danger-subtle text-danger' : ($u->role === 'panitia' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-primary-subtle text-primary') }} rounded-pill px-3">
                            {{ strtoupper($u->role) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $u->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill px-3">
                            {{ strtoupper($u->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            <form method="POST" action="{{ route('admin.users.role', $u->id) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <select name="role" class="form-select form-select-sm" style="width: 120px;">
                                    <option value="mahasiswa" {{ $u->role === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="panitia" {{ $u->role === 'panitia' ? 'selected' : '' }}>Panitia</option>
                                    <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Simpan</button>
                            </form>

                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-status', $u->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $u->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-3">
                                    {{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection