<?php

namespace App\Http\Controllers\Siswa;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};
use App\Http\Controllers\Controller;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $pengaduans = Pengaduan::where('user_id', Auth::id())
            ->filter($request->only(['status', 'cari']))
            ->latest()
            ->paginate(10);

        return view('siswa.pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('siswa.pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deskripsi' => 'required|string|min:20',
            'lokasi'    => 'nullable|string|max:255',
            'foto'      => 'nullable|image|max:2048',
        ], [
            'judul.required'     => 'Judul pengaduan wajib diisi.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'prioritas.required' => 'Prioritas wajib dipilih.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min'      => 'Deskripsi minimal 20 karakter.',
            'foto.image'         => 'File harus berupa gambar.',
            'foto.max'           => 'Ukuran foto maksimal 2MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id'   => Auth::id(),
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'prioritas' => $request->prioritas,
            'deskripsi' => $request->deskripsi,
            'lokasi'    => $request->lokasi,
            'foto'      => $fotoPath,
            'status'    => 'menunggu',
        ]);

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim! Kami akan segera menindaklanjutinya.');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())->findOrFail($id);
        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())
            ->where('status', 'menunggu')
            ->findOrFail($id);
        return view('siswa.pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('user_id', Auth::id())
            ->where('status', 'menunggu')
            ->findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'kategori'  => 'required|string',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'deskripsi' => 'required|string|min:20',
            'lokasi'    => 'nullable|string|max:255',
            'foto'      => 'nullable|image|max:2048',
        ]);

        $fotoPath = $pengaduan->foto;
        if ($request->hasFile('foto')) {
            if ($fotoPath) Storage::disk('public')->delete($fotoPath);
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        $pengaduan->update([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'prioritas' => $request->prioritas,
            'deskripsi' => $request->deskripsi,
            'lokasi'    => $request->lokasi,
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('siswa.pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }
}
