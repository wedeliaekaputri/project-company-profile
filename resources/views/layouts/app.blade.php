<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasa Foto Jakarta - Company Profile</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js CDN (Wajib untuk slider foto di Home) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen font-sans">

    <!-- NAVBAR / HEADER (4 Menu Utama) -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Jasa Foto Jakarta" class="h-20 w-auto">
            </a>
            <nav class="space-x-8 font-medium text-sm">
                <a href="/" class="hover:text-gray-500 transition">Home</a>
                <a href="/jasa-foto-video" class="hover:text-gray-500 transition">Jasa Foto & Video</a>
                <a href="/jasa-desain" class="hover:text-gray-500 transition">Jasa Desain</a>
                <a href="/portofolio" class="hover:text-gray-500 transition">Portofolio</a>
            </nav>
        </div>
    </header>

    <!-- KONTEN UTAMA HALAMAN -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER (Kontak & Alamat yang sudah dirapikan ke tengah) -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-10 text-sm text-gray-600">
        <div class="max-w-xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-8 text-center md:text-left">
            <div class="flex flex-col items-center md:items-start">
                <div>
                    <h3 class="font-bold text-gray-900 mb-3 tracking-wide">KONTAK KAMI</h3>
                    <p>Instagram: @jasafotojakarta</p>
                    <p>Telepon / WhatsApp: 0896-4667-3343</p>
                    <p>Email: bd.jasafotojakarta@gmail.com</p>
                    <p>YouTube: JasaFotoJakarta</p>
                </div>
            </div>
            <div class="flex flex-col items-center md:items-start">
                <div>
                    <h3 class="font-bold text-gray-900 mb-3 tracking-wide">ALAMAT KAMI</h3>
                    <p>Ruko Serpong Nova Casa Square,</p>
                    <p>Jl. Raya Serpong no. 9,</p>
                    <p>Tangerang Selatan, 15310 Indonesia.</p>
                </div>
            </div>
        </div>
        <div class="max-w-xl mx-auto px-6 pt-8 mt-8 border-t border-gray-100 text-center text-xs text-gray-400">
            &copy; 2026 jasafotojakarta.com. All rights reserved.
        </div>
    </footer>

</body>
</html>