<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller 
{
    // Halaman Utama Dashboard
    public function index() {
        return view('dashboard'); 
    }

    // FUNGSI BARU: Untuk Laporan Harian
    public function indexHarian() {
        $laporans = Laporan::latest()->get(); // Mengambil semua data laporan
        return view('laporan.harian', compact('laporans'));
    }

    // FUNGSI BARU: Untuk Arsip Gambar
    public function indexArsip() {
    // Pastikan ini mengambil data yang kolom gambarnya ADA (tidak null)
    $laporans = Laporan::whereNotNull('gambar')->latest()->get();
    
    // Debugging: Buka ini jika halaman tetap kosong padahal sudah upload gambar
    // dd($laporans); 

    return view('laporan.arsip', compact('laporans'));
}

    public function store(Request $request)
    {
        $laporan = new Laporan();
        $laporan->judul = $request->input('judul'); 
        $laporan->deskripsi = $request->input('deskripsi');
        
        if ($request->hasFile('gambar')) {
            $laporan->gambar = $request->file('gambar')->store('laporan', 'public');
        }

        $laporan->save(); 

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }

    public function destroy($id) 
    {
        Laporan::destroy($id);
        return redirect()->back()->with('success', 'Laporan dihapus!');
    }

    public function edit($id) 
    {
        $laporan = Laporan::findOrFail($id);
        return response()->json($laporan); 
    }

    public function update(Request $request, $id) 
    {
        $laporan = Laporan::findOrFail($id);
        
        $laporan->update([
            'judul' => $request->judul, 
            'deskripsi' => $request->deskripsi,
        ]);
        
        return redirect()->back()->with('success', 'Laporan berhasil diperbarui!');
    }
}