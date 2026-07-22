@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>Detail Riwayat Donor</h3>

        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th width="30%">Nama Donor</th>
                    <td>{{ $riwayatDonor->donor->nama }}</td>
                </tr>

                <tr>
                    <th>Golongan Darah</th>
                    <td>{{ $riwayatDonor->donor->golongan_lengkap }}</td>
                </tr>

                <tr>
                    <th>Tanggal Donor</th>
                    <td>{{ $riwayatDonor->tanggal_donor }}</td>
                </tr>

                <tr>
                    <th>Lokasi</th>
                    <td>{{ $riwayatDonor->lokasi }}</td>
                </tr>

                <tr>
                    <th>Jumlah Darah</th>
                    <td>{{ $riwayatDonor->jumlah_darah }} ml</td>
                </tr>

                <tr>
                    <th>Keterangan</th>
                    <td>{{ $riwayatDonor->keterangan ?? '-' }}</td>
                </tr>

            </table>

            <a href="{{ route('riwayat-donor.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection