<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $pengaduans = Pengaduan::with('user')
            ->filter($request->only(['status', 'prioritas', 'kategori', 'cari']))
            ->latest()
            ->paginate(15);

        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);

        $prev = Pengaduan::where('id', '<', $id)->orderBy('id', 'desc')->first();
        $next = Pengaduan::where('id', '>', $id)->orderBy('id', 'asc')->first();

        return view('admin.pengaduan.show', compact('pengaduan', 'prev', 'next'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $request->validate([
            'status'       => 'required|in:menunggu,diproses,selesai,ditolak',
            'respon_admin' => 'nullable|string|max:2000',
        ]);

        $pengaduan->update([
            'status'       => $request->status,
            'respon_admin' => $request->respon_admin,
        ]);

        return redirect()->route('admin.pengaduan.show', $id)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
