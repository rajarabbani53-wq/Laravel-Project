@extends('layouts.app')

@section('content')

@php

$bloodStocks = $bloodStocks ?? collect();

$urgentStocks = $urgentStocks ?? collect();

$searchResult = $searchResult ?? null;

$totalRiwayat = $totalRiwayat ?? 0;

$donorHariIni = $donorHariIni ?? 0;

$donorBulanIni = $donorBulanIni ?? 0;

$canDonate = $canDonate ?? false;

$progress = $progress ?? 0;

@endphp


@if(session('success'))

<div class="max-w-7xl mx-auto mt-6 px-6">

    <div class="rounded-2xl bg-green-50 border border-green-200 p-5">

        <p class="text-green-700">
            {{ session('success') }}
        </p>

    </div>

</div>

@endif



<!-- ================= HERO SECTION ================= -->

<section class="relative overflow-hidden bg-gradient-to-br from-red-50 via-white to-red-100">


<div class="absolute -top-20 -left-20 w-72 h-72 bg-red-200/30 rounded-full blur-3xl"></div>


<div class="absolute -bottom-20 -right-20 w-96 h-96 bg-red-300/20 rounded-full blur-3xl"></div>



<div class="relative max-w-7xl mx-auto px-6 py-20">


<div class="grid lg:grid-cols-2 gap-14 items-center">



<!-- ================= LEFT HERO ================= -->


<div>



<span class="inline-flex items-center gap-2 bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold shadow">

❤️ Donor Darah Digital

</span>




<h1 class="mt-6 text-5xl lg:text-6xl font-extrabold text-gray-800 leading-tight">

Setetes Darah,

<span class="text-red-600">

Sejuta Harapan

</span>

</h1>




<p class="mt-6 text-lg text-gray-500 leading-8 max-w-xl">

Donor darah kini lebih mudah.

Cari stok darah secara real-time,
daftar donor secara online,
dan bantu menyelamatkan lebih banyak nyawa.

</p>




<div class="mt-10 flex flex-wrap gap-4">



@if(auth()->check())


<a href="{{ route('dashboard') }}"

class="px-8 py-4 rounded-2xl bg-gradient-to-r from-red-500 to-red-700 text-white font-bold shadow-lg hover:scale-105 transition">

🚀 Dashboard Saya

</a>



<a href="{{ route('donor.index') }}"

class="px-8 py-4 rounded-2xl bg-green-600 text-white font-bold shadow-lg hover:bg-green-700 transition">

❤️ Donor Sekarang

</a>



@else



<a href="{{ route('register') }}"

class="px-8 py-4 rounded-2xl bg-gradient-to-r from-red-500 to-red-700 text-white font-bold shadow-lg hover:scale-105 transition">

Daftar Sekarang

</a>



<a href="#cek-stok"

class="px-8 py-4 rounded-2xl border-2 border-red-200 text-red-600 font-bold hover:bg-red-50 transition">

Lihat Stok Darah

</a>



@endif



</div>





<!-- ================= STATISTIK ================= -->


<div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">



<div class="bg-white rounded-2xl shadow p-6">

<p class="text-gray-500">

Total Riwayat

</p>


<h2 class="text-3xl font-bold">

{{ number_format($totalRiwayat) }}

</h2>

</div>





<div class="bg-white rounded-2xl shadow p-6">


<p class="text-gray-500">

Hari Ini

</p>


<h2 class="text-3xl font-bold text-green-600">

{{ number_format($donorHariIni) }}

</h2>


</div>





<div class="bg-white rounded-2xl shadow p-6">


<p class="text-gray-500">

Bulan Ini

</p>


<h2 class="text-3xl font-bold text-blue-600">

{{ number_format($donorBulanIni) }}

</h2>


</div>



</div>





<!-- ================= STATUS DONOR ================= -->


@if(auth()->check())


<div class="mt-8 bg-white rounded-2xl shadow p-6">


<h3 class="text-xl font-bold text-gray-800">

Status Donor Anda

</h3>



@if($canDonate)


<p class="mt-4 text-green-600 font-bold">

✅ Anda sudah bisa donor kembali.

</p>



@else


<p class="mt-4 text-yellow-600 font-bold">

⏳ Belum waktunya donor.

</p>



@endif




<div class="w-full bg-gray-200 rounded-full h-4 mt-6">


<div

class="bg-red-600 h-4 rounded-full"

style="width: {{ $progress }}%">

</div>


</div>



</div>


@endif



</div>
<!-- ================= RIGHT HERO ================= -->

<div id="cek-stok">


<div class="bg-white rounded-[32px] shadow-2xl border border-gray-100 overflow-hidden">



<div class="bg-gradient-to-r from-red-500 to-red-700 p-6 text-white">


<h2 class="text-2xl font-bold">

Cari Ketersediaan Darah

</h2>



<p class="text-red-100 mt-2">

Temukan stok darah secara cepat dan akurat.

</p>


</div>





<div class="p-8">



<form action="{{ route('landing.search') }}" method="POST">

@csrf




<div class="space-y-6">



<!-- Golongan Darah -->

<div>


<label class="block mb-2 text-sm font-semibold text-gray-700">

Golongan Darah

</label>



<select

name="blood_type"

required

class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 focus:ring-2 focus:ring-red-400">


<option value="A">
A
</option>


<option value="B">
B
</option>


<option value="AB">
AB
</option>


<option value="O">
O
</option>


</select>


</div>





<!-- Rhesus -->

<div>


<label class="block mb-2 text-sm font-semibold text-gray-700">

Rhesus

</label>



<select

name="rhesus"

required

class="w-full rounded-2xl border border-gray-200 bg-gray-50 px-5 py-4 focus:ring-2 focus:ring-red-400">



<option value="+">
+
</option>



<option value="-">
-
</option>



</select>


</div>






<button

type="submit"

class="w-full py-4 rounded-2xl bg-gradient-to-r from-red-500 to-red-700 text-white font-bold shadow-lg hover:-translate-y-1 transition">


🔍 Periksa Ketersediaan


</button>



</div>



</form>






<!-- HASIL PENCARIAN -->


@if($searchResult)



<div class="mt-8 rounded-2xl border border-red-100 bg-red-50 p-6">


<div class="flex justify-between items-center">



<div>


<p class="text-gray-500">

Golongan Darah

</p>



<h2 class="text-4xl font-bold text-red-600">


{{ $searchResult->blood_type }}{{ $searchResult->rhesus }}


</h2>



</div>





<div class="text-right">


<p class="text-gray-500">

Stok

</p>



<h2 class="text-3xl font-bold">


{{ $searchResult->jumlah_kantong }}


</h2>



<p class="text-sm text-gray-500">

Kantong

</p>



</div>




</div>






<div class="mt-5 pt-5 border-t">


<p class="text-gray-500 text-sm">


📍 {{ $searchResult->location }}


</p>



</div>



</div>





@elseif(request()->isMethod('post') && !$searchResult)



<div class="mt-8 rounded-2xl bg-yellow-50 border border-yellow-200 p-6">



<h2 class="font-bold text-yellow-700">

Data tidak ditemukan.

</h2>



<p class="text-sm text-gray-500 mt-2">

Silakan pilih golongan darah lainnya.

</p>



</div>



@endif





</div>



</div>



</div>



</div>



</div>



</section>
<!-- ================= EMERGENCY ALERT ================= -->

@if($urgentStocks->count() > 0)


<section class="py-10 bg-red-50 border-y border-red-100">


<div class="max-w-7xl mx-auto px-6">


<div class="rounded-3xl bg-gradient-to-r from-red-500 via-red-600 to-red-700 p-8 text-white shadow-xl">



<div class="flex flex-col lg:flex-row justify-between items-center gap-6">





<div>


<p class="uppercase tracking-widest text-red-100 text-sm">

⚠ Kondisi Darurat

</p>




<h2 class="text-3xl font-bold mt-2">

Stok Darah Sedang Menipis

</h2>





<p class="mt-3 text-red-100">

Beberapa golongan darah membutuhkan donor segera.

</p>






<div class="flex flex-wrap gap-3 mt-5">



@foreach($urgentStocks as $urgent)



<span class="bg-white text-red-600 font-bold px-4 py-2 rounded-xl">


{{ $urgent->blood_type }}{{ $urgent->rhesus }}


</span>



@endforeach



</div>



</div>







<div>


@if(!auth()->check())



<div class="flex flex-wrap justify-center gap-4">



<a href="{{ route('login') }}"

class="px-8 py-4 rounded-2xl bg-white text-red-600 font-bold shadow-lg hover:scale-105 transition">


Login


</a>




<a href="{{ route('register') }}"

class="px-8 py-4 rounded-2xl border-2 border-white text-white font-bold hover:bg-white hover:text-red-600 transition">


Register


</a>



</div>





@else



<div class="flex flex-wrap justify-center gap-4">



<a href="{{ route('dashboard') }}"

class="px-8 py-4 rounded-2xl bg-white text-red-600 font-bold shadow-lg">


Dashboard


</a>





<a href="{{ route('donor.index') }}"

class="px-8 py-4 rounded-2xl bg-green-600 text-white font-bold shadow-lg hover:bg-green-700 transition">


❤️ Donor Sekarang


</a>






<form method="POST" action="{{ route('logout') }}">


@csrf



<button

class="px-8 py-4 rounded-2xl border-2 border-white font-bold hover:bg-white hover:text-red-600 transition">


Logout


</button>



</form>




</div>




@endif




</div>





</div>



</div>



</div>


</section>



@endif
<!-- ================= STOCK SECTION ================= -->


<section class="py-20">


<div class="max-w-7xl mx-auto px-6">





<div class="text-center mb-14">


<p class="text-red-500 font-semibold uppercase tracking-[4px]">

Stok Darah

</p>




<h2 class="text-4xl font-bold mt-3 text-gray-800">

Informasi Ketersediaan Darah

</h2>




<p class="text-gray-500 mt-3">

Data diperbarui secara berkala oleh PMI dan Rumah Sakit.

</p>



</div>







<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">





@forelse($bloodStocks as $stock)





<div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition overflow-hidden">






<!-- HEADER CARD -->

<div class="bg-gradient-to-r from-red-500 to-red-700 p-5">


<div class="flex justify-between items-center">


<h2 class="text-3xl font-bold text-white">

{{ $stock->blood_type }}{{ $stock->rhesus }}

</h2>



<div class="text-4xl">

🩸

</div>


</div>


</div>






<!-- BODY CARD -->


<div class="p-6">





                    <h3 class="text-5xl font-bold text-gray-800">

{{ $stock->jumlah_kantong }}

</h3>




<p class="text-gray-500 mt-2">

Kantong Darah

</p>







@php


$maxStock = 100;


$stockProgress = min(

($stock->jumlah_kantong / $maxStock) * 100,

100

);


@endphp







<!-- PROGRESS -->


<div class="mt-6">


<div class="flex justify-between text-sm">


<span>

Persediaan

</span>



<span>

{{ round($stockProgress) }}%

</span>


</div>





<div class="w-full h-3 rounded-full bg-gray-200 mt-2">


<div


class="h-3 rounded-full

@if($stock->status == 'Aman')

bg-green-500


@elseif($stock->status == 'Menipis')

bg-yellow-500


@else

bg-red-500


@endif
"


style="width: {{ $stockProgress }}%">



</div>


</div>


</div>







<!-- STATUS -->


<div class="mt-6">



@if($stock->status == 'Aman')



<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

🟢 Aman

</span>




@elseif($stock->status == 'Menipis')



<span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

🟡 Menipis

</span>




@else



<span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

🔴 Kritis

</span>



@endif



</div>







<p class="mt-6 text-gray-500 text-sm">


📍 {{ $stock->location }}


</p>






</div>



</div>







@empty





<div class="col-span-4">


<div class="bg-white rounded-3xl shadow-lg p-16 text-center">





<div class="text-7xl">

🩸

</div>





<h2 class="text-2xl font-bold mt-5">

Belum Ada Data

</h2>





<p class="text-gray-500 mt-3">

Belum ada data stok darah tersedia.

</p>





</div>


</div>






@endforelse






</div>





</div>


</section>
<!-- ================= MANFAAT DONOR ================= -->


<section class="py-20 bg-white">


<div class="max-w-7xl mx-auto px-6">



<div class="grid lg:grid-cols-2 gap-14 items-center">





<!-- LEFT -->

<div>




<h2 class="text-4xl font-bold text-gray-800">

Mengapa Harus Donor Darah?

</h2>




<p class="mt-5 text-gray-500 leading-8">

Donor darah memberikan manfaat bagi penerima
maupun pendonor. Setiap tetes darah memiliki arti
besar bagi kehidupan seseorang.

</p>






@php


$benefits = [


[

'icon'=>'❤️',

'title'=>'Menyelamatkan Nyawa',

'desc'=>'Satu kantong darah dapat membantu beberapa pasien yang membutuhkan.'

],



[

'icon'=>'🩺',

'title'=>'Menjaga Kesehatan',

'desc'=>'Donor membantu tubuh memproduksi sel darah merah baru.'

],




[

'icon'=>'💖',

'title'=>'Berbagi Kepedulian',

'desc'=>'Menjadi bagian dari aksi kemanusiaan.'

],





[

'icon'=>'💪',

'title'=>'Tubuh Lebih Sehat',

'desc'=>'Membantu menjaga keseimbangan zat besi dalam tubuh.'

]


];


@endphp







<div class="space-y-6 mt-10">





@foreach($benefits as $item)





<div class="flex gap-5">





<div class="text-4xl">

{{ $item['icon'] }}

</div>






<div>



<h3 class="text-xl font-bold text-gray-800">

{{ $item['title'] }}

</h3>





<p class="text-gray-500 mt-1">

{{ $item['desc'] }}

</p>





</div>





</div>






@endforeach






</div>





</div>










<!-- RIGHT STATISTIK -->



<div class="rounded-[40px] bg-gradient-to-br from-red-500 to-red-700 p-10 text-white shadow-2xl">





<div class="space-y-10">





<div>


<h2 class="text-5xl font-bold">

1000+

</h2>



<p class="text-red-100">

Kantong darah tersalurkan

</p>


</div>







<div>


<h2 class="text-5xl font-bold">

500+

</h2>




<p class="text-red-100">

Pendonor aktif

</p>



</div>







<div>


<h2 class="text-5xl font-bold">

24

</h2>



<p class="text-red-100">

Rumah sakit & PMI bekerja sama

</p>



</div>







</div>





</div>






</div>




</div>


</section>
<!-- ================= CTA ================= -->


<section class="pb-24">


<div class="max-w-6xl mx-auto px-6">





<div class="rounded-[40px] bg-gradient-to-r from-red-600 via-red-500 to-red-700 p-16 text-center text-white shadow-2xl">





<h2 class="text-5xl font-bold">

Setetes Darah, Sejuta Harapan ❤️

</h2>






<p class="mt-6 text-lg text-red-100 max-w-3xl mx-auto leading-8">

Mari menjadi bagian dari gerakan kemanusiaan.

Donor darah Anda dapat menjadi harapan
bagi mereka yang sedang berjuang.

</p>







<div class="mt-10 flex justify-center gap-4 flex-wrap">





@if(!auth()->check())





<a href="{{ route('login') }}"

class="px-8 py-4 rounded-2xl bg-white text-red-600 font-bold shadow-lg hover:scale-105 transition">


Login


</a>






<a href="{{ route('register') }}"

class="px-8 py-4 rounded-2xl border-2 border-white text-white font-bold hover:bg-white hover:text-red-600 transition">


Register


</a>







@else






<a href="{{ route('dashboard') }}"

class="px-8 py-4 rounded-2xl bg-white text-red-600 font-bold shadow-lg">


Dashboard


</a>







<a href="{{ route('donor.index') }}"

class="px-8 py-4 rounded-2xl bg-green-600 text-white font-bold shadow-lg hover:bg-green-700 transition">


❤️ Donor Sekarang


</a>








<form method="POST" action="{{ route('logout') }}">


@csrf





<button

type="submit"

class="px-8 py-4 rounded-2xl border-2 border-white font-bold hover:bg-white hover:text-red-600 transition">


Logout


</button>





</form>







@endif






</div>






</div>





</div>



</section>





@endsection