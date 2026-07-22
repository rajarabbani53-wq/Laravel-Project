<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{


    /**
     * Menampilkan semua data donor
     */
    public function index(Request $request)
    {

        $query = Donor::query();



        // Search nama / NIK

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where(
                    'nama',
                    'like',
                    '%' . $request->search . '%'
                )
                ->orWhere(
                    'nik',
                    'like',
                    '%' . $request->search . '%'
                );

            });

        }




        // Filter golongan darah

        if ($request->filled('golongan_darah')) {

            $query->where(
                'golongan_darah',
                $request->golongan_darah
            );

        }





        $donors = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();






        // Statistik

        $total = Donor::count();


        $a = Donor::where(
            'golongan_darah',
            'A'
        )->count();


        $b = Donor::where(
            'golongan_darah',
            'B'
        )->count();


        $ab = Donor::where(
            'golongan_darah',
            'AB'
        )->count();


        $o = Donor::where(
            'golongan_darah',
            'O'
        )->count();







        return view(
            'donor.index',
            compact(
                'donors',
                'total',
                'a',
                'b',
                'ab',
                'o'
            )
        );

    }









    /**
     * Form tambah donor
     */
    public function create()
    {

        return view(
            'donor.create'
        );

    }









    /**
     * Simpan donor baru
     */
    public function store(Request $request)
{
    $validated = $request->validate([
    'nama' => 'required|string|max:255',
    'nik' => 'required|string|max:20|unique:donors',
    'jenis_kelamin' => 'required|in:L,P',
    'golongan_darah' => 'required|in:A,B,AB,O',
    'rhesus' => 'required|in:+,-',
    'tanggal_lahir' => 'required|date',
    'no_hp' => 'required|string|max:20',
    'alamat' => 'required|string',
]);

$validated['user_id'] = auth()->id();

$donor = Donor::create($validated);

return redirect()
    ->route('donor.show', $donor)
    ->with('success', 'Data donor berhasil ditambahkan.');
    }









    /**
     * Detail donor
     */
    public function show(Donor $donor)
    {
        // Ambil riwayat donor
        $riwayat = $donor->riwayatDonors()
            ->latest('tanggal_donor')
            ->get();

        return view(
            'donor.show',
            compact(
                'donor',
                'riwayat'
            )
        );
    }









    /**
     * Form edit donor
     */
    public function edit(Donor $donor)
    {

        return view(
            'donor.edit',
            compact('donor')
        );

    }









    /**
     * Update donor
     */
    public function update(
        Request $request,
        Donor $donor
    )
    {


        $validated = $request->validate([


            'nama'
                =>
            'required|string|max:255',



            'nik'
                =>
            'required|string|max:20|unique:donors,nik,' . $donor->id,



            'jenis_kelamin'
                =>
            'required|in:L,P',



            'golongan_darah'
                =>
            'required|in:A,B,AB,O',



            'rhesus'
                =>
            'required|in:+,-',



            'tanggal_lahir'
                =>
            'required|date',



            'no_hp'
                =>
            'required|string|max:20',



            'alamat'
                =>
            'required|string',


        ]);






        $donor->update(
            $validated
        );







        return redirect()

            ->route(
                'donor.index'
            )

            ->with(
                'success',
                'Data donor berhasil diperbarui.'
            );

    }









    /**
     * Hapus donor
     */
    public function destroy(Donor $donor)
    {
        // Hapus riwayat donor terkait
        if ($donor->riwayatDonors()->exists()) {
            $donor->riwayatDonors()->delete();
        }

        $donor->delete();







        return redirect()

            ->route(
                'donor.index'
            )

            ->with(
                'success',
                'Data donor berhasil dihapus.'
            );


    }


}