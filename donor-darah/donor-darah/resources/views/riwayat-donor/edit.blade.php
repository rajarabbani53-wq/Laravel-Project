@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto py-8 px-6">

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold mb-6">
            Edit Riwayat Donor
        </h1>

        @if ($errors->any())

            <div class="bg-red-100 border border-red-300 text-red-700 rounded-xl p-4 mb-5">

                <ul class="list-disc ml-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('riwayat-donor.update', $riwayat->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Nama Donor
                </label>

                <select
                    name="donor_id"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

                    @foreach(\App\Models\Donor::all() as $donor)

                        <option value="{{ $donor->id }}"
                            {{ old('donor_id', $riwayat->donor_id) == $donor->id ? 'selected' : '' }}>
                            {{ $donor->nama }} ({{ $donor->nik }})
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Tanggal Donor
                </label>

                <input
                    type="date"
                    name="tanggal_donor"
                    value="{{ old('tanggal_donor', $riwayat->tanggal_donor) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

            </div>

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Lokasi
                </label>

                <input
                    type="text"
                    name="lokasi"
                    value="{{ old('lokasi', $riwayat->lokasi) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Contoh: PMI Kota Tangerang"
                    required>

            </div>

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Berat Badan (kg)
                </label>

                <input
                    type="number"
                    name="berat_badan"
                    value="{{ old('berat_badan', $riwayat->berat_badan) }}"
                    min="1"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <div class="mb-5">

                <label class="block font-semibold mb-2">
                    Tekanan Darah
                </label>

                <input
                    type="text"
                    name="tekanan_darah"
                    value="{{ old('tekanan_darah', $riwayat->tekanan_darah) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Contoh: 120/80">

            </div>

            <div class="mb-6">

                <label class="block font-semibold mb-2">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3">{{ old('keterangan', $riwayat->keterangan) }}</textarea>

            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl">

                    Update

                </button>

                <a href="{{ route('riwayat-donor.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 px-6 py-3 rounded-xl">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection

