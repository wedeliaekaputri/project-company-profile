@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">
   
    <div class="text-center max-w-3xl mx-auto mb-20">
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-slate-900">
            <span class="text-blue-600">Jasa Desain Grafis</span>
        </h1>
        <p class="text-slate-600 text-base leading-relaxed">
            Tingkatkan daya tarik visual dan estetika brand Anda melalui layanan desain kreatif profesional yang komunikatif dan berkarakter.
        </p>
    </div>

    <div class="space-y-20">
        
        <div class="pb-20 border-b border-slate-200">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">01</span>
                <h2 class="text-2xl font-bold text-slate-900">Design Menubook</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/or1.jpg') }}" alt="Design Menubook 1" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/or2.jpg') }}" alt="Design Menubook 2" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/or3.jpg') }}" alt="Design Menubook 3" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Jasa perancangan dan tata letak (layout) buku menu restoran atau kafe yang estetis, rapi, dan mudah dibaca. Kami memadukan tipografi yang tepat, hierarki visual yang jelas, serta penataan foto makanan yang menggugah selera untuk mencerminkan kelas dan karakter kuliner tempat usaha Anda.
            </p>
        </div>


        <div class="pb-20 border-b border-slate-200">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">02</span>
                <h2 class="text-2xl font-bold text-slate-900">Design Feeds Instagram</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/ma1.jpg') }}" alt="Design Feeds 1" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/ma3.jpg') }}" alt="Design Feeds 2" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/ma6.jpg') }}" alt="Design Feeds 3" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Pembuatan template dan konten visual feed Instagram yang konsisten, modern, dan selaras dengan identitas brand Anda. Layanan ini membantu mempercantik tampilan profil media sosial bisnis, meningkatkan *engagement*, serta menarik perhatian audiens secara lebih efektif melalui estetika visual yang profesional.
            </p>
        </div>


        <div class="pb-12">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">03</span>
                <h2 class="text-2xl font-bold text-slate-900">Design Poster Promosi</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/o2.jpg') }}" alt="Design Poster 1" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/o3.jpg') }}" alt="Design Poster 2" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-desain/o4.jpg') }}" alt="Design Poster 3" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Desain poster promosi digital maupun cetak untuk keperluan peluncuran produk baru, diskon, event spesial, hingga kampanye pemasaran brand Anda. Kami merancang poster dengan kombinasi warna yang kuat dan pesan yang *catchy* agar langsung memikat perhatian target pasar dalam sekilas pandang.
            </p>
        </div>

    </div>

    <div class="border-t border-slate-300 mt-12 pt-8 flex justify-start">
        <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900 transition">
            &larr; Kembali ke Beranda
        </a>
    </div>

</div>
@endsection