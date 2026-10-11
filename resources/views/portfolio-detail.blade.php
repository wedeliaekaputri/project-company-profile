@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-12">
    <!-- Tombol Kembali -->
    <div class="mb-6">
        <a href="{{ url('/portofolio') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-gray-900 transition">
            &larr; Kembali ke Daftar Portofolio
        </a>
    </div>

    <!-- Detail Proyek -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden p-8">
        <div class="mb-6">
            <span class="inline-block bg-gray-100 text-gray-800 text-xs px-3 py-1 rounded-full font-medium mb-3">{{ $portfolio->kategori }}</span>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $portfolio->judul }}</h1>
            <div class="flex gap-4 text-xs text-gray-500">
                <span>Klien: <strong class="text-gray-800">{{ $portfolio->klien }}</strong></span>
                <span>•</span>
                <span>Tahun: <strong class="text-gray-800">{{ $portfolio->tahun }}</strong></span>
            </div>
        </div>

        <!-- Media Utama (Gambar / Video YouTube) -->
        @php
            $galeriData = json_decode($portfolio->galeri, true);
        @endphp

        @if(isset($galeriData['youtube']))
            <div class="rounded-lg overflow-hidden bg-black mb-8 aspect-video w-full">
                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $galeriData['youtube'] }}" frameborder="0" allowfullscreen></iframe>
            </div>
        @else
            <div class="rounded-lg overflow-hidden bg-gray-100 mb-8 max-h-[450px] flex items-center justify-center">
                <img src="{{ asset($portfolio->gambar) }}" alt="{{ $portfolio->judul }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Deskripsi Proyek -->
        <div class="mb-8">
            <h3 class="font-bold text-lg text-gray-900 mb-3">Deskripsi Proyek</h3>
            <p class="text-base text-gray-700 leading-relaxed">{{ $portfolio->deskripsi }}</p>
        </div>

        <!-- Galeri Foto Tambahan (Muncul saat diklik) -->
        @if(!isset($galeriData['youtube']) && is_array($galeriData))
        <div class="mb-8">
            <h3 class="font-bold text-lg text-gray-900 mb-4">Galeri Dokumentasi Proyek Lainnya</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($galeriData as $foto)
                <div class="h-48 rounded-lg overflow-hidden border border-gray-200 bg-gray-50 shadow-sm">
                    <img src="{{ asset($foto) }}" alt="Galeri Proyek" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Tombol Kembali di Bawah -->
        <div class="border-t border-gray-100 pt-6 flex justify-start">
            <a href="{{ url('/portofolio') }}" class="bg-gray-900 text-white px-6 py-2.5 rounded-md text-sm font-medium hover:bg-gray-800 transition">
                &larr; Kembali
            </a>
        </div>
    </div>
</div>
@endsection