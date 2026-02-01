<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;

class SiswaAspirasiController extends Controller
{
    /**
     * Dashboard Siswa dengan Statistik Real
     */
    public function dashboard()
    {
        $id_siswa = session('siswa_id');
        if (!$id_siswa) return redirect()->route('login');

        $stats = [
            'total' => Aspirasi::where('id_siswa', $id_siswa)->count(),
            'menunggu' => Aspirasi::where('id_siswa', $id_siswa)->where('status', 'Menunggu')->count(),
            'proses' => Aspirasi::where('id_siswa', $id_siswa)->where('status', 'Proses')->count(),
            'selesai' => Aspirasi::where('id_siswa', $id_siswa)->where('status', 'Selesai')->count(),
        ];

        return view('siswa.dashboard', compact('stats'));
    }

    public function index()
    {
        $id_siswa = session('siswa_id');
        $aspirasis = Aspirasi::where('id_siswa', $id_siswa)
                    ->with('kategori')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('siswa.aspirasi.index', compact('aspirasis'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('siswa.aspirasi.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        Aspirasi::create([
            'id_siswa' => session('siswa_id'),
            'id_kategori' => $request->id_kategori,
            'tanggal' => $request->tanggal,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('siswa.aspirasi.index')->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function show($id)
    {
        $aspirasi = Aspirasi::where('id_siswa', session('siswa_id'))->findOrFail($id);
        return view('siswa.aspirasi.show', compact('aspirasi'));
    }

    public function edit($id)
    {
        $aspirasi = Aspirasi::where('id_siswa', session('siswa_id'))->findOrFail($id);
        
        // Proteksi: Hanya bisa edit jika status Menunggu
        if ($aspirasi->status !== 'Menunggu') {
            return redirect()->route('siswa.aspirasi.index')->with('error', 'Aspirasi yang sedang diproses tidak dapat diubah.');
        }

        $kategoris = Kategori::all();
        return view('siswa.aspirasi.edit', compact('aspirasi', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $aspirasi = Aspirasi::where('id_siswa', session('siswa_id'))->findOrFail($id);

        if ($aspirasi->status !== 'Menunggu') {
            return redirect()->route('siswa.aspirasi.index')->with('error', 'Aspirasi yang sedang diproses tidak dapat diubah.');
        }

        $request->validate([
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'lokasi' => 'required|string|max:255',
            'keterangan' => 'required|string',
        ]);

        $aspirasi->update([
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('siswa.aspirasi.index')->with('success', 'Aspirasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $aspirasi = Aspirasi::where('id_siswa', session('siswa_id'))->findOrFail($id);

        if ($aspirasi->status !== 'Menunggu') {
            return redirect()->route('siswa.aspirasi.index')->with('error', 'Aspirasi yang sedang diproses tidak dapat dihapus.');
        }

        $aspirasi->delete();

        return redirect()->route('siswa.aspirasi.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
