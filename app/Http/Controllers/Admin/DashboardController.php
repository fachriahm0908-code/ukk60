<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'    => Pengaduan::count(),
            'menunggu' => Pengaduan::where('status', 'menunggu')->count(),
            'diproses' => Pengaduan::where('status', 'diproses')->count(),
            'selesai'  => Pengaduan::where('status', 'selesai')->count(),
            'ditolak'  => Pengaduan::where('status', 'ditolak')->count(),
        ];

        $pengaduanTerbaru = Pengaduan::with('user')->latest()->take(8)->get();

        $prioritasTinggi = Pengaduan::with('user')
            ->where('prioritas', 'tinggi')
            ->whereIn('status', ['menunggu', 'diproses'])
            ->latest()
            ->take(5)
            ->get();

        $perKategori = Pengaduan::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'pengaduanTerbaru', 'prioritasTinggi', 'perKategori'));
    }
}
