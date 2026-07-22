@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">

            <h3>Tambah Riwayat Donor</h3>

        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('riwayat-donor.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Nama Donor</label>

                    <select name="blood_type"required>
                        
                    <select name="rhesus"required>

                        <option value="">-- Pilih Donor --</option>

                        @foreach($donors as $donor)

                            <option value="{{ $donor->id }}"
                                {{ old('donor_id') == $donor->id ? 'selected' : '' }}>

                                {{ $donor->nama }}
                                ({{ $donor->golongan_darah }}{{ $donor->rhesus }})

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">Tanggal Donor</label>

                    <input
                        type="date"
                        name="tanggal_donor"
                        class="form-control"
                        value="{{ old('tanggal_donor') }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Lokasi Donor</label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control"
                        value="{{ old('lokasi') }}"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Jumlah Darah (ml)</label>

                    <input
                        type="number"
                        name="jumlah_darah"
                        class="form-control"
                        value="{{ old('jumlah_darah') }}"
                        min="100"
                        max="500"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Keterangan</label>

                    <textarea
                        name="keterangan"
                        rows="4"
                        class="form-control">{{ old('keterangan') }}</textarea>

                </div>

                <button class="btn btn-danger">

                    Simpan

                </button>

                <a href="{{ route('riwayat-donor.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection