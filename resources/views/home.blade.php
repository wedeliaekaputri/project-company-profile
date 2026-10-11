@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
    <!-- Bagian Teks Sambutan -->
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl mb-6">
            Profesional Photography & Design Studio di Jakarta
        </h1>
        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
            Selamat datang di <span class="font-semibold text-gray-900">jasafotojakarta.com</span>. Kami menyediakan layanan dokumentasi fotografi komersial, makanan, interior, hingga desain grafis kreatif untuk meningkatkan kualitas visual brand dan bisnis Anda.
        </p>
        <div class="flex justify-center gap-4">
            <a href="/jasa-foto-video" class="bg-gray-900 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-800 transition">Layanan Kami</a>
            <a href="/portofolio" class="bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition">Jelajahi Portofolio</a>
        </div>
    </div>

    <!-- Bagian Slider / Carousel Foto Portofolio Home -->
    <div class="max-w-4xl mx-auto mb-16">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">Galeri Unggulan</h2>
        
        <div x-data="{ 
            activeSlide: 1, 
            slides: [
                { id: 1, img: '{{ asset('images/home/slide1.jpg') }}', title: 'Food & Commercial Photography' },
                { id: 2, img: '{{ asset('images/home/slide2.jpg') }}', title: 'Interior & Architecture Shoot' },
                { id: 3, img: '{{ asset('images/home/slide3.jpg') }}', title: 'Creative Social Media Design' }
            ],
            next() {
                this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1;
            },
            prev() {
                this.activeSlide = this.activeSlide === 1 ? this.slides.length : this.activeSlide - 1;
            }
        }" class="relative rounded-xl overflow-hidden shadow-md bg-gray-100 border border-gray-200">

            <div class="relative h-80 w-full">
                <template x-for="slide in slides" :key="slide.id">
                    <div x-show="activeSlide === slide.id" class="absolute inset-0 transition-opacity duration-700 ease-in-out">
                        <img :src="slide.img" :alt="slide.title" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 to-transparent p-6 text-white">
                            <h3 class="text-lg font-semibold" x-text="slide.title"></h3>
                        </div>
                    </div>
                </template>
            </div>

            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow transition focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow transition focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div class="absolute bottom-3 right-6 flex space-x-2">
                <template x-for="slide in slides" :key="slide.id">
                    <button @click="activeSlide = slide.id" :class="{ 'bg-white': activeSlide === slide.id, 'bg-white/50': activeSlide !== slide.id }" class="w-3 h-3 rounded-full transition"></button>
                </template>
            </div>
        </div>
    </div>

    <!-- BAGIAN TESTIMONI -->
    <div class="pt-8 border-t border-gray-200">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-2">TESTIMONI</h2>
            <p class="text-sm text-gray-600">Apa kata para publik figur dan mitra bisnis mengenai layanan kami.</p>
        </div>

        <!-- 1. Grid Video YouTube -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Video 1: Baim Wong -->
            <div class="bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                <div class="relative h-44 w-full bg-black">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/vuZ9PX4_UDU" title="Baim Wong Testimoni" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-sm text-gray-900 truncate">Ini kata Baim Wong tentang jasafotojakarta</h4>
                    <p class="text-xs text-gray-500 mt-1">Jasafotojakarta</p>
                </div>
            </div>

            <!-- Video 2: Ria Ricis -->
            <div class="bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                <div class="relative h-44 w-full bg-black">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/eckpfc3US-U" title="Ria Ricis Testimoni" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-sm text-gray-900 truncate">Ria Ricis dikerjain jasafotojakarta</h4>
                    <p class="text-xs text-gray-500 mt-1">Jasafotojakarta</p>
                </div>
            </div>

            <!-- Video 3: Teuku Wisnu -->
            <div class="bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                <div class="relative h-44 w-full bg-black">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/MK8hc93eplE" title="Teuku Wisnu Testimoni" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-sm text-gray-900 truncate">Teuku Wisnu di jasafotojakarta.com</h4>
                    <p class="text-xs text-gray-500 mt-1">Jasafotojakarta</p>
                </div>
            </div>
        </div>

        <!-- 2. Grid Testimoni Teks -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Testimoni 1 -->
            <div class="bg-gray-100 p-6 rounded-lg flex flex-col justify-between">
                <p class="text-sm text-gray-700 mb-6 leading-relaxed">
                    "Untuk kualitas foto, ga nyesel dengan harga yang pas dapat hasil yang oke. Secara keseluruhan saya suka dengan Jasafotojakarta.com, Thank you 🙂"
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-sm">KS</div>
                    <div><h4 class="font-bold text-sm text-gray-900">Kaniwa Store</h4></div>
                </div>
            </div>

            <!-- Testimoni 2 -->
            <div class="bg-gray-100 p-6 rounded-lg flex flex-col justify-between">
                <p class="text-sm text-gray-700 mb-6 leading-relaxed">
                    "Thanks to Jasafotojakarta.com crew untuk hasil foto yang bagus, jernih. Editan foto juga bagus. Permintaan selesai pada deadline yang tepat. Sangat profesional. Semoga makin sukses kedepannya. Terima kasih!"
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-sm">CC</div>
                    <div><h4 class="font-bold text-sm text-gray-900">Clara Claudia, Kimikimishop</h4></div>
                </div>
            </div>

            <!-- Testimoni 3 -->
            <div class="bg-gray-100 p-6 rounded-lg flex flex-col justify-between">
                <p class="text-sm text-gray-700 mb-6 leading-relaxed">
                    "Terima kasih untuk pelayanan yang baik dan hasil yang oke banget. Bisnis kami jadi lebih mudah sekarang! Dengan pelayanan yang memuaskan seperti ini, saya yakin Jasafotojakarta.com akan nambah banyak kliennya."
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-sm">AD</div>
                    <div><h4 class="font-bold text-sm text-gray-900">Ayub, PT Deherba Indonesia</h4></div>
                </div>
            </div>

            <!-- Testimoni 4 -->
            <div class="bg-gray-100 p-6 rounded-lg flex flex-col justify-between">
                <p class="text-sm text-gray-700 mb-6 leading-relaxed">
                    "Pas banget hasil foto plus editan untuk ke Timoer Shoes. Hasil fotonya bagus. Editannya detail, jadi look akhirnya mantaap. Pokoknya keren deh. Buat yang lagi nyari nyari studio foto produk langsung aja ke Jasafotojakarta.com. Highly recommended!"
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-sm">DS</div>
                    <div><h4 class="font-bold text-sm text-gray-900">Dimas, Timoer Shoes</h4></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection