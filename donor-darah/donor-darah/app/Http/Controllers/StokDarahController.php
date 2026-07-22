<?php

namespace App\Http\Controllers;

use App\Models\StokDarah;
use Illuminate\Http\Request;

class StokDarahController extends Controller
{
    /**
     * Menampilkan semua data stok darah
     */
    public function index()
    {
        $stocks = StokDarah::latest()->get();
        return view('stok-darah.index', compact('stocks'));
    }
    /**
     * Form tambah data
     */
    public function create()
    {
        return view('stok-darah.create');
    }

    /**
     * Simpan data
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'blood_type' => 'required|in:A,B,AB,O',
            'rhesus' => 'required|in:+,-',
            'jumlah_kantong' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
        ]);

        if ($validated['jumlah_kantong'] <= 5) {
            $validated['status'] = 'Kritis';
        } elseif ($validated['jumlah_kantong'] <= 15) {
            $validated['status'] = 'Menipis';
        } else {
            $validated['status'] = 'Aman';
        }

        StokDarah::create($validated);

        return redirect()
            ->route('stok-darah.index')
            ->with('success', 'Data stok darah berhasil ditambahkan.');
    }

    /**
     * Detail data
     */
    public function show(StokDarah $stok_darah)
    {
        return view('stok-darah.show', [
            'stokDarah' => $stok_darah
        ]);
    }

    /**
     * Form edit
     */
    public function edit(StokDarah $stok_darah)
    {
        return view('stok-darah.edit', [
            'stokDarah' => $stok_darah
        ]);
    }

    /**
     * Update data
     */
    public function update(Request $request, StokDarah $stok_darah)
    {
        $validated = $request->validate([
            'blood_type' => 'required|in:A,B,AB,O',
            'rhesus' => 'required|in:+,-',
            'jumlah_kantong' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
        ]);

        if ($validated['jumlah_kantong'] <= 5) {
            $validated['status'] = 'Kritis';
        } elseif ($validated['jumlah_kantong'] <= 15) {
            $validated['status'] = 'Menipis';
        } else {
            $validated['status'] = 'Aman';
        }

        $stok_darah->update($validated);

        return redirect()
            ->route('stok-darah.index')
            ->with('success', 'Data stok darah berhasil diperbarui.');
    }

    /**
     * Hapus data
     */
    public function destroy(StokDarah $stok_darah)
    {
        $stok_darah->delete();

        return redirect()
            ->route('stok-darah.index')
            ->with('success', 'Data stok darah berhasil dihapus.');
    }
}