@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-4">Jasa Foto & Video</h1>
    <p class="text-gray-600 mb-10 max-w-2xl">Kami melayani berbagai kebutuhan fotografi dan videografi profesional dengan standar kualitas tinggi untuk berbagai jenis industri.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
            <h3 class="font-bold text-lg mb-2 text-gray-900">Food Photography</h3>
            <p class="text-sm text-gray-600">Pemotretan produk makanan dan minuman dengan teknik pencahayaan profesional untuk menu restoran, kafe, dan katalog kuliner.</p>
        </div>
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
            <h3 class="font-bold text-lg mb-2 text-gray-900">Interior Photography</h3>
            <p class="text-sm text-gray-600">Dokumentasi arsitektur dan interior ruang hotel, apartemen, kafe, dan kantor dengan sudut pandang terbaik.</p>
        </div>
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
            <h3 class="font-bold text-lg mb-2 text-gray-900">Product Photography</h3>
            <p class="text-sm text-gray-600">Commercial shoot untuk produk komersial seperti sepatu, kosmetik, fashion, dan aksesoris dengan konsep studio minimalis.</p>
        </div>
        <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
            <h3 class="font-bold text-lg mb-2 text-gray-900">Videografi Profile</h3>
            <p class="text-sm text-gray-600">Produksi video profil perusahaan, promosi produk, hingga liputan acara dokumenter beresolusi tinggi.</p>
        </div>
    </div>
</div>
@endsection