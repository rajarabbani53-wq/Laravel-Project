@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-red-50 via-white to-red-100 py-8">

    <div class="max-w-7xl mx-auto px-4">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <div class="bg-gradient-to-r from-red-600 to-red-500 px-6 py-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">

                <h3 class="text-2xl font-bold text-white">
                    🩸 Data Riwayat Donor
                </h3>

                <a href="{{ route('riwayat-donor.create') }}" class="px-5 py-2.5 rounded-xl bg-white text-red-600 font-semibold hover:bg-red-50 transition">
                    + Tambah Riwayat
                </a>

            </div>

            <div class="p-6">

                @if(session('success'))

                    <div class="bg-green-100 border border-green-200 text-green-700 rounded-2xl p-4 mb-5">

                        {{ session('success') }}

                    </div>

                @endif

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-red-600 text-white">

                            <tr>

                                <th class="px-5 py-4">No</th>
                                <th class="px-5 py-4">Nama Donor</th>
                                <th class="px-5 py-4">Tanggal Donor</th>
                                <th class="px-5 py-4">Lokasi</th>
                                <th class="px-5 py-4">Jumlah Darah</th>
                                <th class="px-5 py-4 text-center">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($riwayats as $riwayat)

                            <tr class="border-b hover:bg-red-50 transition">

                                <td class="px-5 py-4 font-semibold">{{ $loop->iteration }}</td>

                                <td class="px-5 py-4 font-semibold">{{ $riwayat->donor?->nama ?? '-' }}</td>

                                <td class="px-5 py-4">{{ \Carbon\Carbon::parse($riwayat->tanggal_donor)->format('d-m-Y') }}</td>

                                <td class="px-5 py-4">{{ $riwayat->lokasi }}</td>

                                <td class="px-5 py-4">{{ $riwayat->jumlah_darah }} ml</td>

                                <td class="px-5 py-4">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('riwayat-donor.show',$riwayat->id) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">

                                            Detail

                                        </a>

                                        <a href="{{ route('riwayat-donor.edit',$riwayat->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm">

                                            Edit

                                        </a>

                                        <form action="{{ route('riwayat-donor.destroy',$riwayat->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                onclick="return confirm('Hapus data ini?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-10 text-gray-500">

                                    Belum ada riwayat donor.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                @if(method_exists($riwayats,'links'))

                    <div class="mt-6">

                        {{ $riwayats->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection

