@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">
  

    <div class="text-center max-w-3xl mx-auto mb-20">
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-slate-900">
           <span class="text-blue-600"> Portofolio Kami</span>
        </h1>
        <p class="text-slate-600 text-base leading-relaxed">
            Berikut adalah daftar hasil karya fotografi dan desain dari berbagai klien kami. Klik pada salah satu kartu untuk melihat detail proyek.
        </p>
    </div>

   
  
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        @foreach($portfolios as $item)
        
        <a href="{{ route('portfolio.show', $item->id) }}" class="bg-white rounded-none overflow-hidden border border-slate-300 shadow-sm flex flex-col justify-between hover:border-blue-500 hover:shadow-md transition duration-300">
            
            <div class="h-60 w-full bg-slate-100 overflow-hidden relative rounded-none">
                <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                <span class="absolute top-3 left-3 bg-blue-600 text-white text-xs px-3 py-1 font-medium rounded-none shadow-sm">{{ $item->kategori }}</span>
            </div>

         
            <div class="p-6 flex flex-col flex-grow justify-between">
                <div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">{{ $item->judul }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4 line-clamp-2">{{ $item->deskripsi }}</p>
                </div>
                <div class="border-t border-slate-200 pt-4 flex justify-between items-center text-xs text-slate-500">
                    <span>Klien: <strong class="text-slate-800">{{ $item->klien }}</strong></span>
                    <span class="font-mono text-blue-600 font-semibold">Tahun: {{ $item->tahun }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    
    <div class="border-t border-slate-300 pt-8 flex justify-start">
        <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali ke Beranda
        </a>
    </div>

</div>
@endsection