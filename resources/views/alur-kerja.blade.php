@extends('layouts.app')

@section('content')
<div class="bg-white text-slate-800 min-h-screen py-16 px-6 lg:px-12">
    <div class="max-w-7xl mx-auto">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4 leading-tight text-slate-900">
                Alur Kerja & <span class="text-blue-600">Paket Layanan Kami</span>
            </h1>
            <p class="text-slate-600 text-base leading-relaxed">
                Kami berkomitmen memberikan hasil visual terbaik melalui tahapan kerja yang terstruktur, transparan, serta pilihan paket yang fleksibel bersama <strong class="text-slate-800">jasafotojakarta.com</strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center mb-24">
            
            <div class="lg:col-span-5 space-y-6 text-slate-600 flex flex-col justify-center">
                <h3 class="text-3xl font-bold text-slate-900 leading-snug">
                    Momen Penting <span class="text-blue-600">Enggak Selalu Datang Dua Kali.</span>
                </h3>
                
                <p class="text-base leading-relaxed text-slate-600">
                    Kami paham banget, di sebuah event atau proyek visual ada momen yang cuma berlangsung beberapa detik saja. Dan jujur saja... beberapa detik itulah yang paling krusial.
                </p>

                <p class="text-base leading-relaxed text-slate-600">
                    Mulai dari konsultasi awal, perencanaan ide kreatif, sesi eksekusi lapangan, hingga proses editing & finalisasi. Tim kami memastikan setiap detail tertangkap dengan kualitas visual terbaik yang bener-bener paham sama kebutuhan bisnis kamu.
                </p>

                <div class="pt-2">
                    <a href="https://instagram.com/jasafotojakarta" target="_blank" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-purple-600 via-pink-600 to-orange-500 hover:opacity-90 text-white font-medium px-7 py-3.5 rounded-xl shadow-md transition-all duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        Hubungi via Instagram
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4">
                
                <div class="bg-white border border-slate-200 p-6 rounded-2xl flex items-center justify-between shadow-sm hover:border-blue-500 hover:shadow-md transition duration-300">
                    <div class="flex items-center gap-6">
                        <span class="text-2xl font-extrabold text-blue-600">01</span>
                        <div>
                            <h4 class="font-bold text-slate-900 text-base mb-1">Konsultasi & Meeting Awal</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Klien melakukan meeting bersama tim kami untuk menentukan paket layanan yang dipilih sesuai kebutuhan.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded-2xl flex items-center justify-between shadow-sm hover:border-blue-500 hover:shadow-md transition duration-300">
                    <div class="flex items-center gap-6">
                        <span class="text-2xl font-extrabold text-blue-600">02</span>
                        <div>
                            <h4 class="font-bold text-slate-900 text-base mb-1">Perencanaan & Ide Kreatif (Creative Team)</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Tim kreatif merancang ide konten terbaik, konsep visual, serta strategi estetika promosi brand Anda.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded-2xl flex items-center justify-between shadow-sm hover:border-blue-500 hover:shadow-md transition duration-300">
                    <div class="flex items-center gap-6">
                        <span class="text-2xl font-extrabold text-blue-600">03</span>
                        <div>
                            <h4 class="font-bold text-slate-900 text-base mb-1">Sesi Eksekusi Lapangan (Production)</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Fotografer dan videografer profesional mendatangi lokasi klien atau studio dengan perlengkapan terbaik.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 p-6 rounded-2xl flex items-center justify-between shadow-sm hover:border-blue-500 hover:shadow-md transition duration-300">
                    <div class="flex items-center gap-6">
                        <span class="text-2xl font-extrabold text-blue-600">04</span>
                        <div>
                            <h4 class="font-bold text-slate-900 text-base mb-1">Proses Editing & Finalisasi</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Tahap penyempurnaan hasil akhir, pengeditan profesional, hingga file siap digunakan sesuai kesepakatan.</p>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="border-t border-slate-200 pt-16 mb-16" x-data="{ selectedPackage: null }">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-3">Pilihan Paket Layanan</h2>
                <p class="text-sm text-slate-600">Klik salah satu paket di bawah untuk melihat detail pilihan Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div @click="selectedPackage = 'Starter'" 
                     :class="{ 'border-blue-600 ring-2 ring-blue-500 bg-blue-50/30': selectedPackage === 'Starter', 'border-slate-200 hover:border-blue-400': selectedPackage !== 'Starter' }"
                     class="bg-white border-2 rounded-2xl p-6 flex flex-col justify-between cursor-pointer transition-all duration-300 shadow-sm">
                    <div>
                        <span class="inline-block bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium mb-4">Paket Utama</span>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Starter</h3>
                        <p class="text-xs text-blue-600 font-semibold mb-4">UNTUK YANG BARU MULAI USAHA</p>
                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            Solusi pas dan efisien untuk bisnis rintisan yang membutuhkan dokumentasi foto produk berkualitas standar komersial untuk kebutuhan katalog awal.
                        </p>
                    </div>
                    <div class="border-t border-slate-100 pt-4 text-xs font-medium text-slate-500 flex justify-between items-center">
                        <span>Cocok untuk UMKM & Brand Baru</span>
                        <span class="text-blue-600 font-bold" x-show="selectedPackage === 'Starter'">✓ Dipilih</span>
                    </div>
                </div>

                <div @click="selectedPackage = 'Full Service'" 
                     :class="{ 'border-blue-600 ring-2 ring-blue-500 bg-blue-50/30': selectedPackage === 'Full Service', 'border-slate-200 hover:border-blue-400': selectedPackage !== 'Full Service' }"
                     class="bg-white border-2 rounded-2xl p-6 flex flex-col justify-between cursor-pointer transition-all duration-300 shadow-sm">
                    <div>
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium mb-4">Layanan Komplit</span>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Full Service</h3>
                        <p class="text-xs text-blue-600 font-semibold mb-4">UNTUK BISNIS SKALA BESAR & PERUSAHAAN</p>
                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            Layanan eksklusif untuk perusahaan besar. Include tim editor profesional yang langsung melakukan proses editing di lokasi klien secara *real-time*.
                        </p>
                    </div>
                    <div class="border-t border-slate-100 pt-4 text-xs font-medium text-slate-500 flex justify-between items-center">
                        <span>✨ Include On-Site Editor</span>
                        <span class="text-blue-600 font-bold" x-show="selectedPackage === 'Full Service'">✓ Dipilih</span>
                    </div>
                </div>

                <div @click="selectedPackage = 'Custom'" 
                     :class="{ 'border-blue-600 ring-2 ring-blue-500 bg-blue-50/30': selectedPackage === 'Custom', 'border-slate-200 hover:border-blue-400': selectedPackage !== 'Custom' }"
                     class="bg-white border-2 rounded-2xl p-6 flex flex-col justify-between cursor-pointer transition-all duration-300 shadow-sm">
                    <div>
                        <span class="inline-block bg-slate-100 text-slate-700 text-xs px-3 py-1 rounded-full font-medium mb-4">Fleksibel</span>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Custom</h3>
                        <p class="text-xs text-blue-600 font-semibold mb-4">SESUAI KEBUTUHAN KLIEN</p>
                        <p class="text-sm text-slate-600 leading-relaxed mb-6">
                            Paket yang dirancang khusus berdasarkan request unik, skala proyek besar, atau kombinasi layanan foto, video, dan desain grafis custom.
                        </p>
                    </div>
                    <div class="border-t border-slate-100 pt-4 text-xs font-medium text-slate-500 flex justify-between items-center">
                        <span>Menyesuaikan Kebutuhan Khusus</span>
                        <span class="text-blue-600 font-bold" x-show="selectedPackage === 'Custom'">✓ Dipilih</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="border-t border-slate-200 pt-8 flex justify-start">
            <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-slate-900 transition">
                &larr; Kembali ke Beranda
            </a>
        </div>

    </div>
</div>
@endsection