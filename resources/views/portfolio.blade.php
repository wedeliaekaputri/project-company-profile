@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Portofolio Kami</h1>
    <p class="text-gray-600 mb-10">Berikut adalah daftar hasil karya fotografi dan desain dari berbagai klien kami.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($portfolios as $item)
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
            <img src="{{ $item->gambar }}" alt="{{ $item->judul }}" class="w-full h-56 object-cover bg-gray-100">
            <div class="p-5">
                <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2.5 py-1 rounded-full font-medium mb-3">
                    {{ $item->kategori }}
                </span>
                <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $item->judul }}</h3>
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $item->deskripsi }}</p>
                <div class="border-t border-gray-100 pt-3 flex justify-between text-xs text-gray-500">
                    <span>Klien: <strong class="text-gray-700">{{ $item->klien }}</strong></span>
                    <span>Tahun: <strong class="text-gray-700">{{ $item->tahun }}</strong></span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection