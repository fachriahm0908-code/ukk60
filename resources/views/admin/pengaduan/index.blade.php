@extends('layouts.app')

@section('title', 'Kelola Pengaduan')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h4><i class="bi bi-inbox me-2"></i>Kelola Pengaduan</h4>
            <p>Pantau dan tindaklanjuti semua pengaduan sarana sekolah</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-custom mb-4">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
</div>
@endif

<!-- Table -->
<div class="card-modern p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pengaduan</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td class="text-muted" style="font-size:0.75rem;">#{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>
                        <div class="fw-600" style="font-size:0.875rem;">{{ Str::limit($p->judul, 35) }}</div>
                        <div style="font-size:0.72rem; color:#3a5168;">{{ Str::limit($p->deskripsi, 45) }}</div>
                    </td>
                    <td>
                        <div style="font-size:0.82rem; font-weight:600; color:#0a2342;">{{ $p->user->name }}</div>
                        <div style="font-size:0.72rem; color:#3a5168;">{{ $p->user->email }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background:#deeeff; color:#1a4a8a; font-size:0.72rem; font-weight:600; border-radius:6px; white-space:nowrap;">{{ $p->kategori }}</span>
                    </td>
                    <td style="font-size:0.8rem; color:#3a5168;">{{ Str::limit($p->lokasi ?? '-', 20) }}</td>
                    <td><span class="badge-status badge-{{ $p->prioritas }}">{{ ucfirst($p->prioritas) }}</span></td>
                    <td><span class="badge-status badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                    <td style="font-size:0.78rem; color:#3a5168;">{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-sm"
                           style="background:#deeeff; color:#1a4a8a; border-radius:7px; font-size:0.75rem; font-weight:600; padding:5px 12px; white-space:nowrap;">
                            <i class="bi bi-gear me-1"></i>Kelola
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-2 text-muted"></i>
                        <p class="text-muted mb-0">Tidak ada pengaduan ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengaduans->hasPages())
    <div class="p-3">{{ $pengaduans->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
