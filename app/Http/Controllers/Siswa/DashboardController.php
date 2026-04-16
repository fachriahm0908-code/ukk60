<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total'     => Pengaduan::where('user_id', $userId)->count(),
            'menunggu'  => Pengaduan::where('user_id', $userId)->where('status', 'menunggu')->count(),
            'diproses'  => Pengaduan::where('user_id', $userId)->where('status', 'diproses')->count(),
            'selesai'   => Pengaduan::where('user_id', $userId)->where('status', 'selesai')->count(),
        ];

        $pengaduanTerbaru = Pengaduan::where('user_id', $userId)->latest()->take(5)->get();

        return view('siswa.dashboard', compact('stats', 'pengaduanTerbaru'));
    }
}
