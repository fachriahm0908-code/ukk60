@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="page-header">
    <h4><i class="bi bi-people me-2"></i>Data Pengguna</h4>
    <p>Kelola akun siswa dan admin sistem</p>
</div>

@if(session('success'))
<div class="alert alert-success alert-custom mb-4">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<div class="card-modern p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Total Pengaduan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td class="text-muted" style="font-size:0.8rem;">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="background:linear-gradient(135deg,#2979d0,#0a2342); color:white; border-radius:50%; width:34px; height:34px; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.875rem; flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-600" style="font-size:0.875rem;">{{ $user->name }}</div>
                                @if($user->kelas)
                                <div style="font-size:0.72rem; color:#223c55;">{{ $user->kelas }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="font-size:0.82rem; color:#3a5168;">{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-role {{ $user->role === 'admin' ? 'badge-admin' : 'badge-siswa' }}">
                            {{ strtoupper($user->role) }}
                        </span>
                    </td>
                    <td style="font-size:0.8rem; color:#3a5168;">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="fw-600" style="color:#0a2342;">{{ $user->pengaduans_count }}</span>
                        <span style="font-size:0.75rem; color:#3a5168;"> pengaduan</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada pengguna</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-3">{{ $users->links() }}</div>
    @endif
</div>
@endsection
