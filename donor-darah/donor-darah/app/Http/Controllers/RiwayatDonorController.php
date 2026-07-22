<?php

namespace App\Http\Controllers;

use App\Models\RiwayatDonor;
use Illuminate\Http\Request;

class RiwayatDonorController extends Controller
{
    /**
     * Menampilkan semua data riwayat donor
     */
    public function index()
    {
        $riwayats = RiwayatDonor::with('donor')
            ->latest('tanggal_donor')
            ->paginate(10);

        return view('riwayat-donor.index', compact('riwayats'));
    }

    /**
     * Form tambah riwayat donor
     */
    public function create()
    {
        return view('riwayat-donor.create');
    }

    /**
     * Simpan riwayat donor baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:donors,id',
            'tanggal_donor' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'berat_badan' => 'nullable|integer|min:1',
            'tekanan_darah' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        RiwayatDonor::create($validated);

        return redirect()
            ->route('riwayat-donor.index')
            ->with('success', 'Riwayat donor berhasil ditambahkan.');
    }

    /**
     * Detail riwayat donor
     */
    public function show(RiwayatDonor $riwayat_donor)
    {
        return view('riwayat-donor.show', [
            'riwayat' => $riwayat_donor
        ]);
    }

    /**
     * Form edit riwayat donor
     */
    public function edit(RiwayatDonor $riwayat_donor)
    {
        return view('riwayat-donor.edit', [
            'riwayat' => $riwayat_donor
        ]);
    }

    /**
     * Update riwayat donor
     */
    public function update(Request $request, RiwayatDonor $riwayat_donor)
    {
        $validated = $request->validate([
            'donor_id' => 'required|exists:donors,id',
            'tanggal_donor' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'berat_badan' => 'nullable|integer|min:1',
            'tekanan_darah' => 'nullable|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        $riwayat_donor->update($validated);

        return redirect()
            ->route('riwayat-donor.index')
            ->with('success', 'Riwayat donor berhasil diperbarui.');
    }

    /**
     * Hapus riwayat donor
     */
    public function destroy(RiwayatDonor $riwayat_donor)
    {
        $riwayat_donor->delete();

        return redirect()
            ->route('riwayat-donor.index')
            ->with('success', 'Riwayat donor berhasil dihapus.');
    }
}

