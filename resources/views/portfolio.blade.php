@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <!-- Judul Halaman -->
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-4">Portofolio Kami</h1>
        <p class="text-base text-gray-600">Berikut adalah daftar hasil karya fotografi dan desain dari berbagai klien kami. Klik pada salah satu kartu untuk melihat detail proyek.</p>
    </div>

    <!-- Grid Portofolio -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($portfolios as $item)
        <!-- PERHATIKAN BAGIAN INI: Setiap kotak dibungkus tag <a> agar bisa diklik -->
        <a href="{{ route('portfolio.show', $item->id) }}" class="bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition duration-300">
            
            <!-- Media Utama -->
            <div class="h-56 w-full bg-gray-100 overflow-hidden relative">
                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                <span class="absolute top-3 left-3 bg-black/60 text-white text-xs px-2.5 py-1 rounded-full font-medium backdrop-blur-sm">{{ $item->kategori }}</span>
            </div>

            <!-- Teks Keterangan -->
            <div class="p-5 flex flex-col flex-grow justify-between">
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $item->judul }}</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4 line-clamp-2">{{ $item->deskripsi }}</p>
                </div>
                <div class="border-t border-gray-100 pt-4 flex justify-between items-center text-xs text-gray-500">
                    <span>Klien: <strong class="text-gray-800">{{ $item->klien }}</strong></span>
                    <span>Tahun: {{ $item->tahun }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection