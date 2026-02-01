<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AdminAspirasiController extends Controller
{
    /**
     * Dashboard Admin dengan statistik
     */
    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalAspirasi = Aspirasi::count();
        $aspirasiProses = Aspirasi::where('status', 'Proses')->count();
        $aspirasiSelesai = Aspirasi::where('status', 'Selesai')->count();
        
        // Aspirasi terbaru (limit 5)
        $recentAspirasi = Aspirasi::with(['siswa', 'kategori'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa', 
            'totalAspirasi', 
            'aspirasiProses', 
            'aspirasiSelesai', 
            'recentAspirasi'
        ));
    }

    /**
     * List semua aspirasi dengan pagination
     */
    public function index(Request $request)
    {
        $query = Aspirasi::with(['siswa', 'kategori']);

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Kategori
        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        // Filter Siswa
        if ($request->filled('siswa')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('Nama', 'like', '%' . $request->siswa . '%');
            });
        }

        // Filter Tanggal Spesifik
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter Bulan (Format: YYYY-MM)
        if ($request->filled('bulan')) {
            $year = substr($request->bulan, 0, 4);
            $month = substr($request->bulan, 5, 2);
            $query->whereYear('tanggal', $year)->whereMonth('tanggal', $month);
        }

        $aspirasi = $query->latest()->paginate(10);
        $kategoris = Kategori::all();

        return view('admin.aspirasi.index', compact('aspirasi', 'kategoris'));
    }

    /**
     * Detail aspirasi
     */
    public function show($id)
    {
        $aspirasi = Aspirasi::with(['siswa', 'kategori'])->findOrFail($id);
        return view('admin.aspirasi.edit', compact('aspirasi')); // Kita pakai view edit as detail & update
    }

    /**
     * Update status dan feedback
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('admin.aspirasi.index')->with('success', 'Aspirasi berhasil diproses.');
    }

    /**
     * Hapus aspirasi
     */
    public function destroy($id)
    {
        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->delete();

        return redirect()->route('admin.aspirasi.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
