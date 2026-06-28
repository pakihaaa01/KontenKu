<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name') }}</title>
  <link rel="icon" href="{{ asset('images/favicon.png') }}">
  
  {{-- Vite asset loading with fallback --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  {{-- Fallback untuk static assets jika Vite gagal load --}}
  <noscript>
    <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
    <script src="{{ asset('build/assets/app.js') }}" defer></script>
  </noscript>
</head>

<body class="min-h-screen font-sans">
    <!-- Header/Navbar -->
    <header class="fixed w-full z-50">
        <nav class="glassmorphism rounded-b-2xl mx-4 mt-2 px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/favicon.png') }}" alt="Logo Ikon KontenKu" class="logo_favicon" width="40">
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#" class="text-primary-700 hover:text-primary-500 font-medium">Fitur</a>
                    <a href="#" class="text-primary-700 hover:text-primary-500 font-medium">Harga</a>
                    <a href="#" class="text-primary-700 hover:text-primary-500 font-medium">Tentang</a>
                    <a href="#" class="text-primary-700 hover:text-primary-500 font-medium">Kontak</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-primary-700 hover:text-primary-500 font-medium">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition duration-300">Daftar</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-primary-900 leading-tight">
                        Kelola Media Sosial dengan <span class="text-primary-600">Tim</span> Anda
                    </h1>
                    <p class="text-lg text-primary-900 max-w-xl">
                        Platform manajemen konten sosial media yang lengkap dengan AI, penjadwalan, dan kolaborasi tim untuk meningkatkan produktivitas dan engagement.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="#" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium text-center transition duration-300">
                            Mulai Gratis
                        </a>
                        <a href="#" class="glassmorphism hover:bg-white/40 text-primary-700 px-6 py-3 rounded-lg font-medium text-center transition duration-300">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                
                <div class="relative">
                    <div class="glassmorphism rounded-3xl p-6 shadow-xl">
                        <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-2xl p-8">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-primary-800">Dashboard Preview</h3>
                                <div class="flex space-x-2">
                                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-white rounded-xl p-4 shadow-sm">
                                    <p class="text-sm text-primary-600">Total Konten</p>
                                    <p class="text-2xl font-bold text-primary-800">128</p>
                                </div>
                                <div class="bg-white rounded-xl p-4 shadow-sm">
                                    <p class="text-sm text-primary-600">Konten Terjadwal</p>
                                    <p class="text-2xl font-bold text-primary-800">42</p>
                                </div>
                                <div class="bg-white rounded-xl p-4 shadow-sm">
                                    <p class="text-sm text-primary-600">Konten Diupload</p>
                                    <p class="text-2xl font-bold text-primary-800">86</p>
                                </div>
                                <div class="bg-white rounded-xl p-4 shadow-sm">
                                    <p class="text-sm text-primary-600">Anggota Tim</p>
                                    <p class="text-2xl font-bold text-primary-800">5</p>
                                </div>
                            </div>
                            
                            <div class="bg-white rounded-xl p-4 shadow-sm">
                                <div class="flex justify-between items-center mb-2">
                                    <p class="font-medium text-primary-800">Konten Terbaru</p>
                                    <span class="text-xs bg-primary-100 text-primary-700 px-2 py-1 rounded-full">2 baru</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-primary-200 rounded-lg flex items-center justify-center">
                                            <i class="fab fa-tiktok text-primary-700"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-primary-800">Tips Produktivitas</p>
                                            <p class="text-xs text-primary-600">Terjadwal: 15:00</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                                            <i class="fab fa-instagram text-pink-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-primary-800">Story Challenge</p>
                                            <p class="text-xs text-primary-600">Terjadwal: 18:30</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative elements -->
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-primary-200 rounded-full opacity-50 blur-xl"></div>
                    <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-primary-300 rounded-full opacity-30 blur-xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-primary-900 mb-4">Fitur Unggulan Platform</h2>
                <p class="text-lg text-primary-900 max-w-2xl mx-auto">
                    Solusi lengkap untuk mengelola konten media sosial Anda dan tim
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1: Scheduler -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-calendar-alt text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Penjadwalan Konten</h3>
                    <p class="text-primary-900">
                        Jadwalkan postingan untuk TikTok dan Instagram dengan mudah. Atur waktu posting dan dapatkan reminder.
                    </p>
                </div>
                
                <!-- Feature 2: AI Content -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-robot text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">AI Content Generator</h3>
                    <p class="text-primary-900">
                        Hasilkan ide konten, judul FYP, hashtag, dan deskripsi menarik dengan bantuan AI.
                    </p>
                </div>
                
                <!-- Feature 3: Team Management -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-users text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Manajemen Tim</h3>
                    <p class="text-primary-900">
                        Kelola tim hingga 5 anggota, assign task, dan pantau progress konten yang dibuat.
                    </p>
                </div>
                
                <!-- Feature 4: Analytics -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Analytics Dashboard</h3>
                    <p class="text-primary-900">
                        Pantau performa konten dengan grafik dan statistik yang mudah dipahami.
                    </p>
                </div>
                
                <!-- Feature 5: Task Management -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-tasks text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Manajemen Tugas</h3>
                    <p class="text-primary-900">
                        Buat, assign, dan pantau tugas untuk tim dengan status To Do, In Progress, Done, atau Missed.
                    </p>
                </div>
                
                <!-- Feature 6: Multi-platform -->
                <div class="glassmorphism rounded-2xl p-6 hover:bg-white/40 transition duration-300">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <i class="fas fa-share-alt text-primary-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Multi-Platform</h3>
                    <p class="text-primary-900">
                        Kelola konten untuk TikTok dan Instagram dalam satu platform yang terintegrasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 px-4 bg-gradient-to-b from-white to-primary-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-primary-900 mb-4">Cara Kerja Platform</h2>
                <p class="text-lg text-primary-700 max-w-2xl mx-auto">
                    Langkah-langkah mudah untuk memulai menggunakan platform kami
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="glassmorphism w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-700">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Daftar Akun</h3>
                    <p class="text-primary-900">
                        Leader mendaftar dan verifikasi email untuk mengakses platform.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="glassmorphism w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-700">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Tambah Tim</h3>
                    <p class="text-primary-900">
                        Undang hingga 5 anggota tim dan tentukan jobdesk masing-masing.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="glassmorphism w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-700">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Buat & Jadwalkan</h3>
                    <p class="text-primary-900">
                        Buat konten dengan bantuan AI dan jadwalkan posting untuk TikTok & Instagram.
                    </p>
                </div>
                
                <div class="text-center">
                    <div class="glassmorphism w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-primary-700">4</span>
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-2">Pantau & Analisis</h3>
                    <p class="text-primary-900">
                        Pantau progress tim dan analisis performa konten yang sudah diupload.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <div class="glassmorphism rounded-3xl p-8 md:p-12">
                <h2 class="text-3xl md:text-4xl font-bold text-primary-900 mb-4">
                    Siap Meningkatkan Produktivitas Tim Anda?
                </h2>
                <p class="text-lg text-primary-900 mb-8 max-w-2xl mx-auto">
                    Bergabunglah dengan ratusan content creator yang sudah menggunakan platform kami untuk mengelola konten media sosial mereka.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition duration-300">
                        Daftar Sekarang
                    </a>
                    <a href="#" class="glassmorphism hover:bg-white/40 text-primary-700 px-8 py-3 rounded-lg font-medium transition duration-300">
                        Jadwalkan Demo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary-900 text-white py-12 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-rocket text-primary-300 text-2xl"></i>
                        <span class="text-xl font-bold text-white">KontenKu</span>
                    </div>
                    <p class="text-primary-200">
                        Platform manajemen konten sosial media yang lengkap dengan AI, penjadwalan, dan kolaborasi tim.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Platform</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Fitur</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Harga</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Dukungan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Perusahaan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Karir</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-primary-200 hover:text-white transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-4">Hubungi Kami</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-envelope text-primary-300"></i>
                            <span class="text-primary-200">hello@KontenKu.com</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-phone text-primary-300"></i>
                            <span class="text-primary-200">+62 21 1234 5678</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt text-primary-300"></i>
                            <span class="text-primary-200">Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-primary-800 mt-8 pt-8 text-center text-primary-300">
                <p>&copy; 2023 KontenKu. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple script for demo purposes
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling to all links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>