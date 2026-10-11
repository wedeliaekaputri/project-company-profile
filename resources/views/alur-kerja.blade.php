@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-16" x-data="{ selectedPackage: 'full' }">
    <!-- Judul Halaman -->
    <div class="text-center max-w-2xl mx-auto mb-16">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl mb-4">
            Alur Kerja & Paket Layanan Kami
        </h1>
        <p class="text-base text-gray-600 leading-relaxed">
            Kami berkomitmen memberikan hasil visual terbaik melalui tahapan kerja yang terstruktur, transparan, serta pilihan paket yang fleksibel bersama <span class="font-semibold text-gray-900">jasafotojakarta.com</span>.
        </p>
    </div>

    <!-- BAGIAN PILIHAN PAKET FOTO (Bisa Diklik & Berubah Warna Hitam) -->
    <div class="mb-20">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-4">Pilihan Paket Layanan</h2>
        <p class="text-center text-sm text-gray-500 mb-8">Klik salah satu paket di bawah untuk melihat detail pilihan Anda.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Paket Starter -->
            <div @click="selectedPackage = 'starter'" 
                 :class="selectedPackage === 'starter' ? 'bg-gray-900 text-white shadow-lg scale-105 border-gray-900' : 'bg-white text-gray-800 border-gray-200 hover:border-gray-400'"
                 class="p-6 rounded-lg border transition-all duration-300 cursor-pointer flex flex-col justify-between relative">
                <template x-if="selectedPackage === 'starter'">
                    <span class="absolute top-0 right-0 bg-gray-800 text-gray-200 text-xs px-3 py-1 rounded-bl font-medium">Dipilih</span>
                </template>
                <div>
                    <span :class="selectedPackage === 'starter' ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-800'" class="inline-block text-xs px-2.5 py-1 rounded-full font-medium mb-3 transition-colors">Paket Utama</span>
                    <h3 class="font-bold text-xl mb-2">Starter</h3>
                    <p :class="selectedPackage === 'starter' ? 'text-gray-400' : 'text-gray-500'" class="text-xs font-semibold uppercase tracking-wide mb-4 transition-colors">UNTUK YANG BARU MULAI USAHA</p>
                    <p :class="selectedPackage === 'starter' ? 'text-gray-300' : 'text-gray-600'" class="text-sm leading-relaxed mb-6 transition-colors">
                        Solusi pas dan efisien untuk bisnis rintisan yang membutuhkan dokumentasi foto produk berkualitas standar komersial untuk kebutuhan katalog awal.
                    </p>
                </div>
                <div :class="selectedPackage === 'starter' ? 'border-gray-800 text-gray-400' : 'border-gray-100 text-gray-500'" class="border-t pt-4 transition-colors">
                    <span class="text-xs font-medium">Cocok untuk UMKM & Brand Baru</span>
                </div>
            </div>

            <!-- Paket Full Service -->
            <div @click="selectedPackage = 'full'" 
                 :class="selectedPackage === 'full' ? 'bg-gray-900 text-white shadow-lg scale-105 border-gray-900' : 'bg-white text-gray-800 border-gray-200 hover:border-gray-400'"
                 class="p-6 rounded-lg border transition-all duration-300 cursor-pointer flex flex-col justify-between relative">
                <template x-if="selectedPackage === 'full'">
                    <span class="absolute top-0 right-0 bg-gray-800 text-gray-200 text-xs px-3 py-1 rounded-bl font-medium">Favorit / Dipilih</span>
                </template>
                <div>
                    <span :class="selectedPackage === 'full' ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-800'" class="inline-block text-xs px-2.5 py-1 rounded-full font-medium mb-3 transition-colors">Layanan Komplit</span>
                    <h3 class="font-bold text-xl mb-2">Full Service</h3>
                    <p :class="selectedPackage === 'full' ? 'text-gray-400' : 'text-gray-500'" class="text-xs font-semibold uppercase tracking-wide mb-4 transition-colors">UNTUK BISNIS SKALA BESAR & PERUSAHAAN</p>
                    <p :class="selectedPackage === 'full' ? 'text-gray-300' : 'text-gray-600'" class="text-sm leading-relaxed mb-6 transition-colors">
                        Layanan eksklusif untuk perusahaan besar. Include tim editor profesional yang langsung melakukan proses editing di lokasi klien secara *real-time*.
                    </p>
                </div>
                <div :class="selectedPackage === 'full' ? 'border-gray-800 text-gray-400' : 'border-gray-100 text-gray-500'" class="border-t pt-4 transition-colors">
                    <span class="text-xs font-medium">Include On-Site Editor</span>
                </div>
            </div>

            <!-- Paket Custom -->
            <div @click="selectedPackage = 'custom'" 
                 :class="selectedPackage === 'custom' ? 'bg-gray-900 text-white shadow-lg scale-105 border-gray-900' : 'bg-white text-gray-800 border-gray-200 hover:border-gray-400'"
                 class="p-6 rounded-lg border transition-all duration-300 cursor-pointer flex flex-col justify-between relative">
                <template x-if="selectedPackage === 'custom'">
                    <span class="absolute top-0 right-0 bg-gray-800 text-gray-200 text-xs px-3 py-1 rounded-bl font-medium">Dipilih</span>
                </template>
                <div>
                    <span :class="selectedPackage === 'custom' ? 'bg-gray-800 text-gray-300' : 'bg-gray-100 text-gray-800'" class="inline-block text-xs px-2.5 py-1 rounded-full font-medium mb-3 transition-colors">Fleksibel</span>
                    <h3 class="font-bold text-xl mb-2">Custom</h3>
                    <p :class="selectedPackage === 'custom' ? 'text-gray-400' : 'text-gray-500'" class="text-xs font-semibold uppercase tracking-wide mb-4 transition-colors">Sesuai Kebutuhan Klien</p>
                    <p :class="selectedPackage === 'custom' ? 'text-gray-300' : 'text-gray-600'" class="text-sm leading-relaxed mb-6 transition-colors">
                        Paket yang dirancang khusus berdasarkan request unik, skala proyek besar, atau kombinasi layanan foto, video, dan desain grafis custom.
                    </p>
                </div>
                <div :class="selectedPackage === 'custom' ? 'border-gray-800 text-gray-400' : 'border-gray-100 text-gray-500'" class="border-t pt-4 transition-colors">
                    <span class="text-xs font-medium">Menyesuaikan Kebutuhan Khusus</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BAGIAN TAHAPAN / ALUR KERJA -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Tahapan Kerja Sama</h2>
        <div class="space-y-6 max-w-3xl mx-auto">
            <!-- Tahap 1 -->
            <div class="flex gap-6 items-start bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-lg">
                    01
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-1">Konsultasi & Meeting Awal</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Klien melakukan meeting bersama tim kami untuk menentukan paket layanan yang dipilih (Starter, Full Service, atau Custom) yang paling sesuai dengan kebutuhan bisnis.
                    </p>
                </div>
            </div>

            <!-- Tahap 2 -->
            <div class="flex gap-6 items-start bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-lg">
                    02
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-1">Perencanaan & Ide Kreatif (Creative Team)</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Tim kreatif kami merancang ide konten terbaik, konsep visual, serta strategi estetika promosi agar brand Anda tampil menonjol.
                    </p>
                </div>
            </div>

            <!-- Tahap 3 -->
            <div class="flex gap-6 items-start bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-lg">
                    03
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-1">Sesi Eksekusi Lapangan (Photography & Production)</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Tim fotografer dan videografer profesional mendatangi lokasi klien atau studio dengan perlengkapan pencahayaan terbaik.
                    </p>
                </div>
            </div>

            <!-- Tahap 4 -->
            <div class="flex gap-6 items-start bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-lg">
                    04
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-1">Proses Editing & Finalisasi</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Tahap penyempurnaan hasil akhir. Khusus untuk pilihan paket Full Service, editor langsung melakukan proses editing di lokasi klien hingga selesai.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi Bawah -->
    <div class="text-center">
        <a href="/" class="inline-block bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition text-sm">
            &larr; Kembali ke Beranda
        </a>
    </div>
</div>
@endsection