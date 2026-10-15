@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">
    
    <div class="text-center max-w-3xl mx-auto mb-20">
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-slate-900">
            <span class="text-blue-600">Jasa Foto & Video Profesional</span>
        </h1>
        <p class="text-slate-600 text-base leading-relaxed">
            Berikut adalah ragam layanan fotografi dan videografi profesional kami untuk memenuhi berbagai kebutuhan visual bisnis dan acara Anda.
        </p>
    </div>

    <div class="space-y-20">
        
        <div class="pb-20 border-b border-slate-200">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">01</span>
                <h2 class="text-2xl font-bold text-slate-900">Food Photography</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/cg1.jpg') }}" alt="Food Photography 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/cin6.jpg') }}" alt="Food Photography 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/po3.jpg') }}" alt="Food Photography 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Pemotretan produk makanan dan minuman dengan teknik pencahayaan profesional untuk buku menu restoran, kafe, dan katalog kuliner. Kami mengutamakan detail tekstur dan kesegaran warna hidangan agar tampak lebih menggugah selera, meningkatkan daya tarik visual, serta mendongkrak minat beli pelanggan terhadap menu restoran Anda.
            </p>
        </div>


        <div class="pb-20 border-b border-slate-200">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">02</span>
                <h2 class="text-2xl font-bold text-slate-900">Company Profile Photography</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/ho1.jpg') }}" alt="Company Profile 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/ho2.jpg') }}" alt="Company Profile 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-72 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-2 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/ho3.jpg') }}" alt="Company Profile 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Dokumentasi fotografi arsitektur interior ruang hotel, kafe, kantor, serta potret aktivitas profesional perusahaan. Layanan ini dirancang khusus untuk memperkuat citra dan kredibilitas bisnis Anda melalui tangkapan visual ruang yang megah, bersih, serta representasi suasana kerja yang dinamis dan terpercaya.
            </p>
        </div>


        <div class="pb-20 border-b border-slate-200">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">03</span>
                <h2 class="text-2xl font-bold text-slate-900">Product Photography</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/r5.jpg') }}" alt="Product Photography 1" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/r6.jpg') }}" alt="Product Photography 2" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
                <div class="h-80 rounded-none overflow-hidden shadow-sm bg-slate-50 flex items-center justify-center p-4 border border-slate-300 group">
                    <img src="{{ asset('images/jasa-foto-vidio/r7.jpg') }}" alt="Product Photography 3" class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-500 rounded-none">
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Commercial product shoot untuk katalog brand lokal seperti sepatu, kosmetik, fashion, dan berbagai aksesoris pendukung. Kami menggunakan konsep studio minimalis dengan penataan cahaya presisi tinggi untuk menonjolkan keunggulan produk secara detail demi keperluan promosi e-commerce maupun media sosial.
            </p>
        </div>


        <div class="pb-12">
            <div class="flex items-center gap-4 mb-8">
                <span class="text-blue-600 font-bold text-2xl bg-blue-50 px-3.5 py-1 rounded-none border border-blue-200">04</span>
                <h2 class="text-2xl font-bold text-slate-900">Videografi (Reels, Dokumentasi, Stopmotion & Cinematic)</h2>
            </div>
            
            <div class="rounded-none overflow-hidden shadow-sm bg-black mb-8 aspect-video w-full group cursor-pointer relative border border-slate-300" onclick="this.innerHTML='<iframe class=\'w-full h-full\' src=\'https://www.youtube.com/embed/4CuKz0WDihQ?autoplay=1\' title=\'Videografi Showcase\' frameborder=\'0\' allow=\'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\' allowfullscreen></iframe>'">
                
                <img src="https://img.youtube.com/vi/4CuKz0WDihQ/hqdefault.jpg" 
                     onerror="this.onerror=null; this.src='{{ asset('images/video-offline.jpg') }}';" 
                     alt="Videografi Preview" 
                     class="w-full h-full object-cover rounded-none">
                
                <div class="absolute inset-0 flex items-center justify-center bg-black/30 group-hover:bg-black/40 transition">
                    <span class="bg-red-600 text-white w-14 h-14 rounded-full shadow-lg transform group-hover:scale-110 transition flex items-center justify-center">
                        <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                </div>
            </div>

            <p class="text-base text-slate-600 leading-relaxed max-w-4xl">
                Produksi video kreatif dan komprehensif mencakup pembuatan Reels Instagram yang tren, video dokumentasi acara perusahaan, stopmotion interaktif yang unik, hingga video bernuansa cinematic beresolusi tinggi. Kami siap membantu menyampaikan cerita dan pesan brand Anda secara visual melalui karya video yang dinamis dan berkesan.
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