@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
   
    <div class="text-center max-w-2xl mx-auto mb-16">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 mb-4">Jasa Desain Grafis</h1>
        <p class="text-base text-gray-600">Tingkatkan daya tarik visual dan estetika brand Anda melalui layanan desain kreatif profesional yang komunikatif dan berkarakter.</p>
    </div>

    <div class="space-y-20">
        
   
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">1. Design Menubook</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/or1.jpg') }}" alt="Design Menubook 1" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/or2.jpg') }}" alt="Design Menubook 2" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/or3.jpg') }}" alt="Design Menubook 3" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Jasa perancangan dan tata letak (layout) buku menu restoran atau kafe yang estetis, rapi, dan mudah dibaca. Kami memadukan tipografi yang tepat, hierarki visual yang jelas, serta penataan foto makanan yang menggugah selera untuk mencerminkan kelas dan karakter kuliner tempat usaha Anda.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">2. Design Feeds Instagram</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/ma1.jpg') }}" alt="Design Feeds 1" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/ma3.jpg') }}" alt="Design Feeds 2" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/ma6.jpg') }}" alt="Design Feeds 3" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Pembuatan template dan konten visual feed Instagram yang konsisten, modern, dan selaras dengan identitas brand Anda. Layanan ini membantu mempercantik tampilan profil media sosial bisnis, meningkatkan *engagement*, serta menarik perhatian audiens secara lebih efektif melalui estetika visual yang profesional.
            </p>
        </div>


        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">3. Design Poster Promosi</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/o2.jpg') }}" alt="Design Poster 1" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/o3.jpg') }}" alt="Design Poster 2" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
                <div class="h-80 rounded-xl overflow-hidden shadow-sm bg-gray-50 flex items-center justify-center p-2 border border-gray-100">
                    <img src="{{ asset('images/jasa-desain/o4.jpg') }}" alt="Design Poster 3" class="max-h-full max-w-full object-contain hover:scale-105 transition duration-500 rounded-lg">
                </div>
            </div>

            <p class="text-base text-gray-700 leading-relaxed">
                Desain poster promosi digital maupun cetak untuk keperluan peluncuran produk baru, diskon, event spesial, hingga kampanye pemasaran brand Anda. Kami merancang poster dengan kombinasi warna yang kuat dan pesan yang *catchy* agar langsung memikat perhatian target pasar dalam sekilas pandang.
            </p>
        </div>

    </div>
</div>
@endsection