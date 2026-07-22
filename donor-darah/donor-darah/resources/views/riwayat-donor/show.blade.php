@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-red-50 via-white to-red-100 py-8">

    <div class="max-w-4xl mx-auto px-4">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <div class="bg-gradient-to-r from-red-600 to-red-500 px-6 py-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">

                <h3 class="text-2xl font-bold text-white">
                    🩸 Detail Riwayat Donor
                </h3>

                <div class="flex gap-3">

                    <a href="{{ route('riwayat-donor.edit', $riwayat->id) }}"
                       class="px-5 py-2.5 rounded-xl bg-yellow-500 text-white font-semibold hover:bg-yellow-600 transition">
                        ✏️ Edit
                    </a>

                    <a href="{{ route('riwayat-donor.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-gray-500 text-white font-semibold hover:bg-gray-600 transition">
                        ← Kembali
                    </a>

                </div>

            </div>

            <div class="p-8">

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="text-gray-500 text-sm">Nama Donor</label>

                        <p class="font-semibold text-lg">
                            {{ $riwayat->donor?->nama ?? '-' }}
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500 text-sm">Tanggal Donor</label>

                        <p class="font-semibold">
                            {{ $riwayat->tanggal_donor 
                                ? \Carbon\Carbon::parse($riwayat->tanggal_donor)->translatedFormat('d F Y') 
                                : '-' }}
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500 text-sm">Lokasi</label>

                        <p class="font-semibold">
                            {{ $riwayat->lokasi ?? '-' }}
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500 text-sm">Jumlah Darah</label>

                        <p class="font-semibold">
                            {{ $riwayat->jumlah_darah }}
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500 text-sm">Berat Badan</label>

                        <p class="font-semibold">
                            {{ $riwayat->berat_badan ? $riwayat->berat_badan . ' Kg' : '-' }}
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500 text-sm">Tekanan Darah</label>

                        <p class="font-semibold">
                            {{ $riwayat->tekanan_darah ?? '-' }}
                        </p>

                    </div>

                    <div class="md:col-span-2">

                        <label class="text-gray-500 text-sm">Keterangan</label>

                        <p class="font-semibold">
                            {{ $riwayat->keterangan ?? '-' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

