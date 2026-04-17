@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')

<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Buat Pengaduan Baru</h4>
    <p>Sampaikan pengaduan sarana sekolah Anda dengan lengkap dan jelas</p>
</div>

@if($errors->any())
<div class="alert alert-danger alert-custom mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Terdapat kesalahan:</strong>
    <ul class="mb-0 mt-2 ps-3">
        @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-modern p-4">
            <h6 class="fw-700 mb-4 pb-2" style="font-weight:700; border-bottom:2px solid #deeeff; color:#0a2342;">
                <i class="bi bi-file-earmark-text me-2" style="color:#2979d0;"></i>Informasi Pengaduan
            </h6>
            <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control"
                           placeholder="Contoh: Kursi kelas XI IPA 1 rusak parah"
                           value="{{ old('judul') }}" required maxlength="255">
                    <div class="form-text" style="font-size:0.75rem;">Berikan judul yang singkat dan deskriptif</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori Sarana <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Ruang Kelas" {{ old('kategori') == 'Ruang Kelas' ? 'selected' : '' }}>Ruang Kelas</option>
                            <option value="Toilet" {{ old('kategori') == 'Toilet' ? 'selected' : '' }}> Toilet</option>
                            <option value="Perpustakaan" {{ old('kategori') == 'Perpustakaan' ? 'selected' : '' }}> Perpustakaan</option>
                            <option value="Lab Komputer" {{ old('kategori') == 'Lab Komputer' ? 'selected' : '' }}> Lab Komputer</option>
                            <option value="Kantin" {{ old('kategori') == 'Kantin' ? 'selected' : '' }}>Kantin</option>
                            <option value="Lapangan" {{ old('kategori') == 'Lapangan' ? 'selected' : '' }}>Lapangan</option>
                            <option value="Aula" {{ old('kategori') == 'Aula' ? 'selected' : '' }}>Aula</option>
                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                        <select name="prioritas" class="form-select" required>
                            <option value="">-- Pilih Prioritas --</option>
                            <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah - Tidak mengganggu aktivitas</option>
                            <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang - Sedikit mengganggu</option>
                            <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi - Sangat mengganggu/berbahaya</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Spesifik</label>
                    <input type="text" name="lokasi" class="form-control"
                           placeholder="Contoh: Gedung A, Lantai 2, Kelas XI IPA 1"
                           value="{{ old('lokasi') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Pengaduan <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control" rows="5" required
                              placeholder="Deskripsikan dengan jelas">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-send me-2"></i>Kirim Pengaduan
                    </button>
                    <a href="{{ route('siswa.pengaduan.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x me-1"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-modern p-4" style="background:linear-gradient(135deg,#f0f7ff,#deeeff);">
            <h6 class="fw-700 mb-3" style="font-weight:700; color:#0a2342;">
                <i class="bi bi-info-circle me-2" style="color:#2979d0;"></i>Panduan Pengisian
            </h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex gap-2">
                    <span style="background:#2979d0; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0;">1</span>
                    <span style="font-size:0.8rem; color:#3a5168;">Isi judul dengan singkat tapi informatif tentang masalah yang terjadi.</span>
                </div>
                <div class="d-flex gap-2">
                    <span style="background:#2979d0; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0;">2</span>
                    <span style="font-size:0.8rem; color:#3a5168;">Pilih kategori sarana yang sesuai dengan pengaduan Anda.</span>
                </div>
                <div class="d-flex gap-2">
                    <span style="background:#2979d0; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0;">3</span>
                    <span style="font-size:0.8rem; color:#3a5168;">Tentukan prioritas sesuai tingkat urgensi masalah.</span>
                </div>
                <div class="d-flex gap-2">
                    <span style="background:#2979d0; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0;">4</span>
                    <span style="font-size:0.8rem; color:#3a5168;">Tuliskan deskripsi selengkap mungkin agar petugas lebih mudah menangani.</span>
                </div>
                <div class="d-flex gap-2">
                    <span style="background:#2979d0; color:white; border-radius:50%; width:22px; height:22px; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; flex-shrink:0;">5</span>
                    <span style="font-size:0.8rem; color:#3a5168;">Lampirkan foto sebagai bukti visual kondisi kerusakan.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
