@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
    <div class="text-center max-w-2xl mx-auto mb-16">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-4">Jasa Foto & Video</h1>
        <p class="text-base text-gray-600">Berikut adalah ragam layanan fotografi dan videografi profesional kami untuk memenuhi berbagai kebutuhan visual bisnis dan acara Anda.</p>
    </div>

    <div class="space-y-20">
        
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">1. Food Photography</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/cg1.jpg') }}" alt="Food Photography 1" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/cin6.jpg') }}" alt="Food Photography 2" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/po3.jpg') }}" alt="Food Photography 3" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Pemotretan produk makanan dan minuman dengan teknik pencahayaan profesional untuk buku menu restoran, kafe, dan katalog kuliner. Kami mengutamakan detail tekstur dan kesegaran warna hidangan agar tampak lebih menggugah selera, meningkatkan daya tarik visual, serta mendongkrak minat beli pelanggan terhadap menu restoran Anda.
            </p>
        </div>


        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">2. Company Profile Photography</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/ho1.jpg') }}" alt="Company Profile 1" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/ho2.jpg') }}" alt="Company Profile 2" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-72 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/ho3.jpg') }}" alt="Company Profile 3" class="w-full h-full object-cover hover:scale-105 transition duration-500 rounded-lg">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Dokumentasi fotografi arsitektur interior ruang hotel, kafe, kantor, serta potret aktivitas profesional perusahaan. Layanan ini dirancang khusus untuk memperkuat citra dan kredibilitas bisnis Anda melalui tangkapan visual ruang yang megah, bersih, serta representasi suasana kerja yang dinamis dan terpercaya.
            </p>
        </div>


        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">3. Product Photography</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/r5.jpg') }}" alt="Product Photography 1" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/r6.jpg') }}" alt="Product Photography 2" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-foto-vidio/r7.jpg') }}" alt="Product Photography 3" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Commercial product shoot untuk katalog brand lokal seperti sepatu, kosmetik, fashion, dan berbagai aksesoris pendukung. Kami menggunakan konsep studio minimalis dengan penataan cahaya presisi tinggi untuk menonjolkan keunggulan produk secara detail demi keperluan promosi e-commerce maupun media sosial.
            </p>
        </div>


        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">4. Videografi (Reels, Dokumentasi, Stopmotion dan Cinematic)</h2>
            
            <!-- Video Interaktif dengan Fallback Gambar Lokal -->
            <div class="rounded-xl overflow-hidden shadow-sm bg-black mb-6 aspect-video w-full group cursor-pointer relative" onclick="this.innerHTML='<iframe class=\'w-full h-full\' src=\'https://www.youtube.com/embed/4CuKz0WDihQ?autoplay=1\' title=\'Videografi Showcase\' frameborder=\'0\' allow=\'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\' allowfullscreen></iframe>'">
                
                <img src="https://img.youtube.com/vi/4CuKz0WDihQ/hqdefault.jpg" 
                     onerror="this.onerror=null; this.src='{{ asset('images/video-offline.jpg') }}';" 
                     alt="Videografi Preview" 
                     class="w-full h-full object-cover">
                
                <div class="absolute inset-0 flex items-center justify-center bg-black/30 group-hover:bg-black/40 transition">
                    <span class="bg-red-600 text-white p-4 rounded-full shadow-lg transform group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </span>
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Produksi video kreatif dan komprehensif mencakup pembuatan Reels Instagram yang tren, video dokumentasi acara perusahaan, stopmotion interaktif yang unik, hingga video bernuansa cinematic beresolusi tinggi. Kami siap membantu menyampaikan cerita dan pesan brand Anda secara visual melalui karya video yang dinamis dan berkesan.
            </p>
        </div>
@endsection