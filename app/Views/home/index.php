<?= $this->extend('layouts/app') ?>

<?php 
$siteName = $siteSettings['site_name'] ?? 'ITB Tuban';
$logoPath = $siteSettings['logo_path'] ?? 'img/logoitb.png';
?>

<?= $this->section('content') ?>
<!-- Header -->
<header id="mainHeader" class="fixed top-0 w-full z-50 transition-all duration-500">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo with Link -->
            <a href="<?= base_url() ?>" class="flex items-center space-x-3 group">
                <img src="<?= base_url($logoPath) ?>" alt="<?= esc($siteName) ?>" class="h-12 w-12 object-contain">
                <div class="block">
                    <h1 id="headerTitle" class="text-lg font-bold text-white leading-tight transition-colors duration-300 group-hover:text-emerald-200">
                        <?= esc($siteName) ?>
                    </h1>
                    <p id="headerSubtitle" class="text-xs text-white/80 transition-colors duration-300">Institut Teknologi dan Bisnis</p>
                </div>
            </a>
            
            <!-- Desktop Navigation -->
            <nav id="desktopNav" class="hidden lg:flex items-center space-x-1">
                <a href="#tentang" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-handshake-angle mr-2"></i>Tentang
                </a>
                <a href="#layanan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-headset mr-2"></i>Layanan
                </a>
                <a href="#jurusan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-school mr-2"></i>Jurusan
                </a>
                <a href="#form-pengaduan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-paper-plane mr-2"></i>Pengaduan
                </a>
                <a href="<?= base_url('statistik') ?>" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-chart-simple mr-2"></i>Statistik
                </a>
            </nav>
            
            <!-- CTA Buttons -->
            <div id="headerCta" class="hidden lg:flex items-center space-x-3">
                <a href="<?= base_url('auth/login') ?>" id="btnMasuk" class="inline-flex items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white h-10 px-5 text-sm font-medium hover:bg-white/20 transition-all">
                    <i class="fas fa-right-to-bracket mr-2"></i>Masuk
                </a>
                <a href="<?= base_url('auth/register') ?>" id="btnDaftar" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white h-10 px-5 text-sm font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-105 transition-all">
                    <i class="fas fa-user-plus mr-2"></i>Daftar
                </a>
                <!-- PWA Install Button -->
                <button id="pwa-install-btn" style="display:none" class="inline-flex items-center justify-center rounded-xl bg-amber-500 text-white h-10 px-4 text-sm font-medium shadow-lg hover:bg-amber-600 transition-all">
                    <i class="fas fa-download mr-2"></i>Install App
                </button>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg hover:bg-white/10 transition-colors">
                <i id="mobileMenuIcon" class="fas fa-bars text-xl text-white"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="lg:hidden mt-4 hidden">
            <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl border border-slate-700 p-4 space-y-2 shadow-xl">
                <a href="#tentang" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-handshake-angle w-6"></i>Tentang
                </a>
                <a href="#layanan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-headset w-6"></i>Layanan
                </a>
                <a href="#jurusan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-school w-6"></i>Jurusan
                </a>
                <a href="#form-pengaduan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-paper-plane w-6"></i>Pengaduan
                </a>
                <a href="<?= base_url('statistik') ?>" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-chart-simple w-6"></i>Statistik
                </a>
                <hr class="border-slate-600 my-2">
                <a href="<?= base_url('auth/login') ?>" class="flex items-center justify-center px-4 py-3 bg-slate-700 text-white rounded-lg font-medium hover:bg-slate-600 transition">
                    <i class="fas fa-right-to-bracket mr-2"></i>Masuk
                </a>
                <a href="<?= base_url('auth/register') ?>" class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Hero Section - Premium Campus Background -->
<section class="relative min-h-[95vh] lg:min-h-screen flex items-center overflow-hidden pt-24 pb-12 lg:pt-0 lg:pb-0 group/hero">
    <!-- Main Background Image with Zoom Effect -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-[3000ms] ease-out group-hover/hero:scale-110" 
             style="background-image: url('<?= base_url('bg/img.png') ?>');">
        </div>
        <!-- Sophisticated Multi-layer Overlay -->
        <div class="absolute inset-0 bg-slate-950/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/80 via-transparent to-transparent hidden lg:block"></div>
    </div>
    
    <!-- Subtle Animated Particles/Grid -->
    <div class="absolute inset-0 opacity-[0.05] z-[1]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 40px 40px;"></div>
    
    <div class="container mx-auto px-4 sm:px-6 relative z-10 py-12 lg:py-0">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Content Area -->
            <div class="text-center lg:text-left space-y-8">
                <?php 
                $responseRate = ($stats['total_all'] > 0) ? round(($stats['total_selesai'] / $stats['total_all']) * 100) : 0;
                ?>
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-emerald-500/10 backdrop-blur-md border border-emerald-500/20 text-emerald-300 text-xs font-bold uppercase tracking-widest animate-fade-in-down">
                    <span class="relative flex h-2 w-2 mr-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Layanan Aspirasi Terintegrasi
                </div>
                
                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black text-white leading-tight drop-shadow-2xl">
                        Suarakan<br>
                        <span class="bg-gradient-to-r from-emerald-300 via-cyan-300 to-blue-300 bg-clip-text text-transparent">
                            Perubahan Positif
                        </span>
                    </h1>
                    
                    <p class="text-lg sm:text-xl text-white/80 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium drop-shadow-md">
                        <?= esc($siteSettings['site_description'] ?? 'Portal resmi ITB Tuban untuk menjembatani setiap aspirasi demi mewujudkan ekosistem kampus yang lebih unggul dan transparan.') ?>
                    </p>
                </div>
                
                <div class="flex flex-col gap-4 sm:flex-row sm:gap-6 justify-center lg:justify-start pt-4">
                    <a href="#layanan" class="group relative inline-flex items-center justify-center rounded-2xl bg-emerald-500 text-white h-14 sm:h-16 px-10 text-base font-bold overflow-hidden transition-all hover:scale-105 active:scale-95 shadow-xl shadow-emerald-500/30">
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-500 transition-opacity group-hover:opacity-100"></div>
                        <span class="relative flex items-center">
                            <i class="fas fa-paper-plane mr-3 animate-bounce-horizontal"></i>
                            Kirim Aspirasi
                        </span>
                    </a>
                    <a href="<?= base_url('auth/login') ?>" class="group inline-flex items-center justify-center rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 text-white/90 h-14 sm:h-16 px-10 text-base font-bold transition-all hover:bg-white/10 hover:text-white hover:border-emerald-500/50 active:scale-95">
                        <i class="fas fa-fingerprint mr-3 text-emerald-400 group-hover:scale-110 transition-transform"></i>
                        Portal Civitas
                    </a>
                </div>
                
                <!-- Compact Statistics Row -->
                <div class="grid grid-cols-3 gap-4 sm:gap-8 pt-6 border-t border-white/10">
                    <div class="space-y-1">
                        <div class="text-2xl sm:text-3xl font-black text-white"><?= number_format($stats['total_all'] ?? 0) ?></div>
                        <div class="text-[10px] sm:text-xs font-bold text-white/50 uppercase tracking-widest">Total Masuk</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-2xl sm:text-3xl font-black text-emerald-400"><?= number_format($stats['total_selesai'] ?? 0) ?></div>
                        <div class="text-[10px] sm:text-xs font-bold text-white/50 uppercase tracking-widest">Tertangani</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-2xl sm:text-3xl font-black text-blue-400"><?= $responseRate ?>%</div>
                        <div class="text-[10px] sm:text-xs font-bold text-white/50 uppercase tracking-widest">Respons</div>
                    </div>
                </div>
                
                <?php /* Statistics removed as requested */ ?>
            </div>
            
            <!-- Right Column - Pure Aesthetic / Optional Graphic -->
            <div class="hidden lg:flex justify-end items-center relative">
                <!-- Optional: A subtle abstract shape or just leave it empty for background emphasis -->
                <div class="relative group/graphic">
                    <div class="absolute -inset-20 bg-emerald-500/20 rounded-full blur-[100px] opacity-0 group-hover/hero:opacity-100 transition-opacity duration-1000"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 w-full flex justify-center" style="left: 0;">
        <a href="#tentang" class="scroll-indicator flex flex-col items-center text-white/60 hover:text-white transition-colors" data-target="#tentang" style="animation: bounce 2s infinite;">
            <span class="text-xs mb-2">Scroll</span>
            <i class="fas fa-chevron-down text-xl"></i>
        </a>
    </div>
    <style>
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
    </style>
</section>

<!-- About Section -->
<section id="tentang" class="py-24 bg-white relative overflow-hidden scroll-mt-20">
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-50 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    
    <div class="container mx-auto px-6 relative">
        <div id="jurusan" class="text-center mb-16 scroll-mt-24">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Tentang Kami
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Institut Teknologi dan Bisnis <span class="text-blue-600">Tuban</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                Membangun generasi unggul dengan integrasi teknologi dan bisnis untuk masa depan Indonesia
            </p>
        </div>
        
        <!-- Prodi Slider -->
        <div class="relative group">
            <!-- Scroll Container -->
            <div id="prodiSlider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-8 px-4 scrollbar-hide -mx-4 md:mx-0" style="scrollbar-width: none; -ms-overflow-style: none;">
                <!-- Sistem Informasi -->
                <a href="https://itbtuban.ac.id/si/" target="_blank" class="flex-none w-[85%] md:w-[calc(33.333%-16px)] snap-center group/card bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-blue-100 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-blue-500/30">
                        <i class="fas fa-laptop-code text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover/card:text-blue-600 transition-colors">Sistem Informasi</h3>
                    <p class="text-gray-600 text-sm flex-grow">
                        Membekali mahasiswa dengan keahlian teknologi informasi, pemrograman, dan transformasi digital.
                    </p>
                    <div class="mt-4 text-blue-600 text-sm font-medium flex items-center">
                        Lihat Prodi <i class="fas fa-arrow-right ml-2 group-hover/card:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                
                <!-- Bisnis Digital -->
                <a href="https://itbtuban.ac.id/bd/" target="_blank" class="flex-none w-[85%] md:w-[calc(33.333%-16px)] snap-center group/card bg-gradient-to-br from-purple-50 to-fuchsia-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-purple-100 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gradient-to-r from-purple-500 to-fuchsia-500 rounded-xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-purple-500/30">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover/card:text-purple-600 transition-colors">Bisnis Digital</h3>
                    <p class="text-gray-600 text-sm flex-grow">
                        Mencetak profesional bisnis yang menguasai teknologi digital dan strategi e-business modern.
                    </p>
                    <div class="mt-4 text-purple-600 text-sm font-medium flex items-center">
                        Lihat Prodi <i class="fas fa-arrow-right ml-2 group-hover/card:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                
                <!-- Manajemen Ritel -->
                <a href="https://itbtuban.ac.id/mr/" target="_blank" class="flex-none w-[85%] md:w-[calc(33.333%-16px)] snap-center group/card bg-gradient-to-br from-pink-50 to-rose-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-pink-100 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gradient-to-r from-pink-500 to-rose-500 rounded-xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-pink-500/30">
                        <i class="fas fa-store text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover/card:text-pink-600 transition-colors">Manajemen Ritel</h3>
                    <p class="text-gray-600 text-sm flex-grow">
                        Mengembangkan kompetensi manajemen ritel modern, supply chain, dan perilaku konsumen.
                    </p>
                    <div class="mt-4 text-pink-600 text-sm font-medium flex items-center">
                        Lihat Prodi <i class="fas fa-arrow-right ml-2 group-hover/card:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <!-- Entrepreneurship -->
                <a href="https://itbtuban.ac.id/kwu/" target="_blank" class="flex-none w-[85%] md:w-[calc(33.333%-16px)] snap-center group/card bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-emerald-100 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-emerald-500/30">
                        <i class="fas fa-lightbulb text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover/card:text-emerald-600 transition-colors">Entrepreneurship</h3>
                    <p class="text-gray-600 text-sm flex-grow">
                        Melahirkan wirausahawan muda yang inovatif, kreatif, dan mampu menciptakan lapangan kerja.
                    </p>
                    <div class="mt-4 text-emerald-600 text-sm font-medium flex items-center">
                        Lihat Prodi <i class="fas fa-arrow-right ml-2 group-hover/card:translate-x-1 transition-transform"></i>
                    </div>
                </a>
                
                <!-- DKV -->
                <a href="https://itbtuban.ac.id/dkv/" target="_blank" class="flex-none w-[85%] md:w-[calc(33.333%-16px)] snap-center group/card bg-gradient-to-br from-cyan-50 to-sky-50 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 border border-cyan-100 flex flex-col h-full">
                    <div class="w-14 h-14 bg-gradient-to-r from-cyan-500 to-sky-500 rounded-xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-cyan-500/30">
                        <i class="fas fa-palette text-white text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover/card:text-cyan-600 transition-colors">Desain Komunikasi Visual</h3>
                    <p class="text-gray-600 text-sm flex-grow">
                        Menguasai seni desain grafis, multimedia, dan komunikasi visual untuk industri kreatif.
                    </p>
                    <div class="mt-4 text-cyan-600 text-sm font-medium flex items-center">
                        Lihat Prodi <i class="fas fa-arrow-right ml-2 group-hover/card:translate-x-1 transition-transform"></i>
                    </div>
                </a>
            </div>

            <!-- Dots Navigation -->
            <div class="flex justify-center mt-6 space-x-2" id="prodiDots">
                <button class="w-8 h-2 rounded-full bg-blue-600 transition-all duration-300" data-index="0" aria-label="Slide 1"></button>
                <button class="w-2 h-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300" data-index="1" aria-label="Slide 2"></button>
                <button class="w-2 h-2 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300" data-index="2" aria-label="Slide 3"></button>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="layanan" class="py-24 bg-gradient-to-b from-gray-50 to-white scroll-mt-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium mb-4">
                Layanan Pengaduan
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                Bagaimana Kami Membantu Anda
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Dua jalur pengaduan untuk memastikan setiap suara dapat tersampaikan dengan baik
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- Mahasiswa Card -->
            <div class="group relative bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-graduate text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pengaduan Mahasiswa</h3>
                    <p class="text-gray-600 mb-6">
                        Login dengan NIM untuk mengakses fitur pengaduan khusus mahasiswa. Pantau status pengaduan Anda secara real-time dan dapatkan respon langsung dari lembaga terkait.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Tracking status pengaduan
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Notifikasi real-time
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-blue-500 mr-3"></i>
                            Riwayat pengaduan lengkap
                        </li>
                    </ul>
                    <a href="<?= base_url('auth/login') ?>" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-700 group-hover:translate-x-2 transition-transform">
                        Login Mahasiswa <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            
            <!-- Umum Card -->
            <div class="group relative bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/10 to-teal-500/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-teal-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-cyan-500/30 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Pengaduan Umum</h3>
                    <p class="text-gray-600 mb-6">
                        Masyarakat umum dapat langsung menyampaikan pengaduan melalui formulir tanpa perlu mendaftar. Kami menghargai setiap masukan dari Anda.
                    </p>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-cyan-500 mr-3"></i>
                            Tanpa perlu registrasi
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-cyan-500 mr-3"></i>
                            Proses cepat dan mudah
                        </li>
                        <li class="flex items-center text-gray-700">
                            <i class="fas fa-check-circle text-cyan-500 mr-3"></i>
                            Konfirmasi via email
                        </li>
                    </ul>
                    <a href="#form-pengaduan" class="inline-flex items-center text-cyan-600 font-semibold hover:text-cyan-700 group-hover:translate-x-2 transition-transform">
                        Isi Formulir <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Form Section -->
<section id="form-pengaduan" class="py-24 bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 relative overflow-hidden scroll-mt-20">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500 rounded-full filter blur-[100px]"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-indigo-500 rounded-full filter blur-[120px]"></div>
    </div>
    
    <div class="container mx-auto px-6 relative">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur text-white/90 rounded-full text-sm font-medium mb-4">
                    <i class="fas fa-paper-plane mr-2"></i>Formulir Pengaduan
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                    Sampaikan Pengaduan Anda
                </h2>
                <p class="text-white/70">
                    Isi formulir di bawah ini untuk menyampaikan pengaduan, kritik, atau saran
                </p>
            </div>
            
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-6 p-4 rounded-2xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 flex items-center backdrop-blur">
                    <i class="fas fa-check-circle mr-3 text-xl"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-6 p-4 rounded-2xl bg-red-500/20 border border-red-500/30 text-red-300 flex items-center backdrop-blur">
                    <i class="fas fa-exclamation-circle mr-3 text-xl"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="mb-6 p-4 rounded-2xl bg-red-500/20 border border-red-500/30 text-red-300 backdrop-blur">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div class="bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20 p-8 sm:p-10" id="pengaduan-form">
                <form method="POST" action="<?= base_url('pengaduan-umum') ?>" enctype="multipart/form-data" class="space-y-6" id="pengaduanForm" autocomplete="on">
                    <?= csrf_field() ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="nama_lengkap" class="text-sm font-medium text-white/90">Nama Lengkap <span class="text-red-400">*</span></label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required autocomplete="name" class="flex h-12 w-full rounded-xl border border-white/20 bg-white/5 px-4 py-2 text-white placeholder:text-white/40 focus:bg-white/10 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="space-y-2">
                            <label for="email" class="text-sm font-medium text-white/90">Email <span class="text-red-400">*</span></label>
                            <input type="email" id="email" name="email" value="<?= old('email') ?>" required autocomplete="email" class="flex h-12 w-full rounded-xl border border-white/20 bg-white/5 px-4 py-2 text-white placeholder:text-white/40 focus:bg-white/10 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all" placeholder="contoh@email.com">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="no_hp" class="text-sm font-medium text-white/90">Nomor HP <span class="text-red-400">*</span></label>
                        <input type="tel" id="no_hp" name="no_hp" value="<?= old('no_hp') ?>" required autocomplete="tel" class="flex h-12 w-full rounded-xl border border-white/20 bg-white/5 px-4 py-2 text-white placeholder:text-white/40 focus:bg-white/10 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="space-y-2">
                        <label for="isi_pengaduan" class="text-sm font-medium text-white/90">Isi Pengaduan <span class="text-red-400">*</span></label>
                        <textarea id="isi_pengaduan" name="isi_pengaduan" rows="5" required class="flex w-full rounded-xl border border-white/20 bg-white/5 px-4 py-3 text-white placeholder:text-white/40 focus:bg-white/10 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all resize-y" placeholder="Jelaskan pengaduan, kritik, atau saran Anda secara detail..."><?= old('isi_pengaduan') ?></textarea>
                    </div>
                    
                    <div class="space-y-2">
                        <label for="lampiran" class="text-sm font-medium text-white/90">Bukti Pendukung (Opsional)</label>
                        <div class="relative">
                            <input type="file" id="lampiran" name="lampiran[]" multiple <?= attachments_input_attrs() ?> class="flex min-h-12 w-full rounded-xl border border-white/20 bg-white/5 px-4 py-3 text-white file:mr-4 file:rounded-lg file:border-0 file:bg-blue-500 file:px-4 file:py-1 file:text-sm file:font-medium file:text-white hover:file:bg-blue-600 cursor-pointer">
                        </div>
                        <p class="text-xs text-white/50"><?= esc(upload_limits_text()) ?></p>
                        <ul id="lampiran-preview" class="hidden space-y-1 text-xs text-white/70"></ul>
                    </div>
                    
                    <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
                    <div class="flex justify-center">
                        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>" data-theme="dark"></div>
                    </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-white h-14 px-8 text-lg font-semibold shadow-2xl shadow-blue-500/30 hover:shadow-blue-500/50 hover:scale-[1.02] transition-all duration-300">
                        <i class="fas fa-paper-plane mr-3"></i>
                        Kirim Pengaduan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 pt-16 pb-8">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="lg:col-span-2">
                <a href="<?= base_url() ?>" class="flex items-center space-x-3 mb-6 group">
                    <img src="<?= base_url($logoPath) ?>" alt="<?= esc($siteName) ?>" class="h-14 w-14 object-contain group-hover:scale-110 transition-transform">
                    <div>
                        <h4 class="text-xl font-bold text-white">ITB Tuban</h4>
                        <p class="text-gray-400 text-sm">Institut Teknologi dan Bisnis</p>
                    </div>
                </a>
                <p class="text-gray-400 max-w-md mb-6">
                    Membangun generasi unggul dengan integrasi teknologi dan bisnis untuk masa depan Indonesia yang lebih baik.
                </p>
                <div class="flex space-x-4">
                    <a href="https://itbtuban.ac.id" target="_blank" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:bg-blue-500 hover:text-white transition-all">
                        <i class="fas fa-globe"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:bg-blue-600 hover:text-white transition-all">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:bg-pink-500 hover:text-white transition-all">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:bg-red-500 hover:text-white transition-all">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links (Dynamic from Settings) -->
            <div>
                <h5 class="text-white font-semibold mb-6">Akses Cepat</h5>
                <?php 
                try {
                    $settingsModel = new \App\Models\SettingsModel();
                    $quickLinks = $settingsModel->getQuickAccessLinks();
                } catch (\Exception $e) {
                    $quickLinks = [
                        ['icon' => 'fas fa-user-graduate', 'name' => 'Login Mahasiswa', 'url' => '/auth/login'],
                        ['icon' => 'fas fa-chart-pie', 'name' => 'Statistik', 'url' => '/statistik'],
                    ];
                }
                ?>
                <ul class="space-y-3">
                    <?php foreach ($quickLinks as $link): ?>
                    <li><a href="<?= base_url(ltrim($link['url'], '/')) ?>" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="<?= esc($link['icon']) ?> w-5 mr-2"></i><?= esc($link['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h5 class="text-white font-semibold mb-6">Kontak</h5>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt w-5 mr-2 mt-1 text-blue-400"></i>
                        <span><?= esc($siteSettings['contact_address'] ?? 'Jl. Raya Perbon, Kec. Tuban, Kabupaten Tuban, Jawa Timur') ?></span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope w-5 mr-2 text-blue-400"></i>
                        <span><?= esc($siteSettings['contact_email'] ?? 'info@itbtuban.ac.id') ?></span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-external-link-alt w-5 mr-2 text-blue-400"></i>
                        <a href="<?= esc($siteSettings['contact_website'] ?? 'https://itbtuban.ac.id') ?>" target="_blank" class="hover:text-white transition-colors"><?= esc(parse_url($siteSettings['contact_website'] ?? 'https://itbtuban.ac.id', PHP_URL_HOST)) ?></a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom -->
        <div class="border-t border-gray-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-gray-500 text-sm">
                <p>&copy; <?= date('Y') ?> <?= esc($siteSettings['copyright'] ?? 'Institut Teknologi dan Bisnis Tuban') ?>. All rights reserved.</p>
                <p class="mt-4 md:mt-0">Sistem Pengaduan Online v2.0</p>
            </div>
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });

    // Prodi Slider Logic
    const slider = document.getElementById('prodiSlider');
    const dots = document.querySelectorAll('#prodiDots button');

    if (slider && dots.length > 0) {
        let isDown = false;
        let startX;
        let scrollLeft;
        let autoSlideInterval;

        // Auto slide function
        const startAutoSlide = () => {
            stopAutoSlide(); // Clear existing to allow restart
            autoSlideInterval = setInterval(() => {
                const cardWidth = slider.querySelector('a').offsetWidth + 24; // width + gap
                const maxScroll = slider.scrollWidth - slider.clientWidth;
                
                let nextScroll = slider.scrollLeft + cardWidth;
                if (nextScroll > maxScroll - 10) { // Near end, loop back
                     slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                     slider.scrollTo({ left: nextScroll, behavior: 'smooth' });
                }
            }, 3500); // 3.5 seconds
        };

        const stopAutoSlide = () => {
             clearInterval(autoSlideInterval);
        };

        // Start auto slide initially
        startAutoSlide();

        // Pause on interaction
        slider.addEventListener('mouseenter', stopAutoSlide);
        slider.addEventListener('mouseleave', startAutoSlide);
        slider.addEventListener('touchstart', stopAutoSlide);
        slider.addEventListener('touchend', startAutoSlide);

        // Update dots on scroll
        slider.addEventListener('scroll', () => {
            const currentScroll = slider.scrollLeft;
            const width = slider.offsetWidth;
            const cardWidth = slider.querySelector('a').offsetWidth + 24;
            // Approximate active index
            const index = Math.round(currentScroll / cardWidth);

            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('w-2', 'bg-gray-300');
                    dot.classList.add('w-8', 'bg-blue-600');
                } else {
                    dot.classList.add('w-2', 'bg-gray-300');
                    dot.classList.remove('w-8', 'bg-blue-600');
                }
            });
        });

        // Click on dots
        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                stopAutoSlide(); // Pause when manually clicking
                const cardWidth = slider.querySelector('a').offsetWidth + 24;
                slider.scrollTo({
                    left: i * cardWidth,
                    behavior: 'smooth'
                });
                // Restart after delay
                setTimeout(startAutoSlide, 5000);
            });
        });

        // Drag to scroll handling (Mouse)
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('cursor-grabbing');
            slider.classList.remove('snap-x', 'snap-mandatory', 'cursor-grab'); // Disable snap while dragging
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
            stopAutoSlide();
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('cursor-grabbing');
            slider.classList.add('snap-x', 'snap-mandatory', 'cursor-grab');
            startAutoSlide();
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('cursor-grabbing');
            slider.classList.add('snap-x', 'snap-mandatory', 'cursor-grab');
            startAutoSlide();
        });

        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2; // Scroll-fast
            slider.scrollLeft = scrollLeft - walk;
        });

        // Add cursor-grab for visual cue
        slider.classList.add('cursor-grab');
    }
    
    // Header scroll effect
    const header = document.getElementById('mainHeader');
    const headerTitle = document.getElementById('headerTitle');
    const headerSubtitle = document.getElementById('headerSubtitle');
    const desktopNav = document.getElementById('desktopNav');
    const btnMasuk = document.getElementById('btnMasuk');
    const mobileMenuIcon = document.getElementById('mobileMenuIcon');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('bg-white/95', 'backdrop-blur-xl', 'shadow-lg', 'border-b', 'border-gray-100');
            headerTitle?.classList.remove('text-white');
            headerTitle?.classList.add('text-gray-900');
            headerSubtitle?.classList.remove('text-white/80');
            headerSubtitle?.classList.add('text-gray-600');
            desktopNav?.querySelectorAll('.nav-link').forEach(a => {
                a.classList.remove('text-white/90', 'hover:text-white', 'hover:bg-white/10');
                a.classList.add('text-gray-700', 'hover:text-emerald-600', 'hover:bg-emerald-50');
            });
            // Fix Masuk button on scroll
            btnMasuk?.classList.remove('bg-white/10', 'border-white/20', 'text-white', 'hover:bg-white/20');
            btnMasuk?.classList.add('bg-gray-100', 'border-gray-200', 'text-gray-700', 'hover:bg-gray-200');
            // Fix hamburger icon color
            mobileMenuIcon?.classList.remove('text-white');
            mobileMenuIcon?.classList.add('text-gray-700');
            mobileMenuBtn?.classList.remove('hover:bg-white/10');
            mobileMenuBtn?.classList.add('hover:bg-gray-100');
        } else {
            header.classList.remove('bg-white/95', 'backdrop-blur-xl', 'shadow-lg', 'border-b', 'border-gray-100');
            headerTitle?.classList.add('text-white');
            headerTitle?.classList.remove('text-gray-900');
            headerSubtitle?.classList.add('text-white/80');
            headerSubtitle?.classList.remove('text-gray-600');
            desktopNav?.querySelectorAll('.nav-link').forEach(a => {
                a.classList.add('text-white/90', 'hover:text-white', 'hover:bg-white/10');
                a.classList.remove('text-gray-700', 'hover:text-emerald-600', 'hover:bg-emerald-50');
            });
            // Reset Masuk button
            btnMasuk?.classList.add('bg-white/10', 'border-white/20', 'text-white', 'hover:bg-white/20');
            btnMasuk?.classList.remove('bg-gray-100', 'border-gray-200', 'text-gray-700', 'hover:bg-gray-200');
            // Reset hamburger icon color
            mobileMenuIcon?.classList.add('text-white');
            mobileMenuIcon?.classList.remove('text-gray-700');
            mobileMenuBtn?.classList.add('hover:bg-white/10');
            mobileMenuBtn?.classList.remove('hover:bg-gray-100');
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                document.getElementById('mobileMenu')?.classList.add('hidden');
            }
        });
    });
    
    // Scroll indicator click handler
    document.querySelectorAll('.scroll-indicator').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const target = document.querySelector(targetId);
            if (target) {
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Multi-file preview for pengaduan form
    document.getElementById('lampiran')?.addEventListener('change', function () {
        const list = document.getElementById('lampiran-preview');
        if (!list) return;
        list.innerHTML = '';
        list.classList.toggle('hidden', this.files.length === 0);
        Array.from(this.files).forEach(function (file) {
            const li = document.createElement('li');
            li.className = 'flex items-center justify-between gap-2 rounded-md bg-white/5 px-2 py-1';
            const name = document.createElement('span');
            name.className = 'truncate';
            name.textContent = file.name;
            const size = document.createElement('span');
            size.className = 'shrink-0 text-white/50';
            size.textContent = (file.size / 1024).toFixed(0) + ' KB';
            li.appendChild(name);
            li.appendChild(size);
            list.appendChild(li);
        });
    });

    // Pengaduan Form AJAX Submit
    document.getElementById('pengaduanForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = this;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Show success modal
                showSuccessModal(result);
                form.reset();
            } else {
                alert(result.message || 'Terjadi kesalahan. Silakan coba lagi.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });

    // Success Modal Functions
    function showSuccessModal(data) {
        const modal = document.getElementById('successModal');
        const titleEl = document.getElementById('successModalTitle');
        const messageEl = document.getElementById('successModalMessage');
        const promoEl = document.getElementById('successModalPromo');
        const btn1 = document.getElementById('successModalBtn1');
        const btn2 = document.getElementById('successModalBtn2');
        
        titleEl.textContent = data.title || 'Terima Kasih!';
        messageEl.textContent = data.message || 'Pengaduan Anda telah berhasil dikirim.';
        
        if (data.promo) {
            promoEl.innerHTML = data.promo;
            promoEl.classList.remove('hidden');
        } else {
            promoEl.classList.add('hidden');
        }
        
        if (data.button1_text && data.button1_url) {
            btn1.textContent = data.button1_text;
            btn1.href = data.button1_url;
            btn1.classList.remove('hidden');
        } else {
            btn1.classList.add('hidden');
        }
        
        if (data.button2_text && data.button2_url) {
            btn2.textContent = data.button2_text;
            btn2.href = data.button2_url;
            btn2.classList.remove('hidden');
        } else {
            btn2.classList.add('hidden');
        }
        
        modal.classList.remove('hidden');
        modal.showModal();
    }

    function closeSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.close();
        modal.classList.add('hidden');
    }

    // Close modal on backdrop click
    document.getElementById('successModal')?.addEventListener('close', function() {
        this.classList.add('hidden');
    });
</script>

<!-- Success Modal -->
<dialog id="successModal" class="modal bg-black/50 backdrop-blur-sm p-0 rounded-2xl border-0 w-full max-w-lg mx-auto mt-20">
    <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-t-2xl p-8 text-center relative">
        <button type="button" onclick="closeSuccessModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 text-white hover:bg-white/30 flex items-center justify-center transition-colors">
            <i class="fas fa-times"></i>
        </button>
        <div class="w-20 h-20 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-check text-4xl text-white"></i>
        </div>
        <h3 id="successModalTitle" class="text-2xl font-bold text-white">Terima Kasih!</h3>
    </div>
    <div class="bg-white p-8 text-center rounded-b-2xl">
        <p id="successModalMessage" class="text-gray-600 mb-4">Pengaduan Anda telah berhasil dikirim. Kami akan memprosesnya secepatnya.</p>
        <div id="successModalPromo" class="hidden my-4"></div>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a id="successModalBtn1" href="#" class="inline-flex items-center justify-center rounded-xl bg-blue-500 text-white h-12 px-6 font-medium hover:bg-blue-600 transition-colors">
                Kirim Lagi
            </a>
            <a id="successModalBtn2" href="#" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white text-gray-700 h-12 px-6 font-medium hover:bg-gray-50 transition-colors">
                Lihat Statistik
            </a>
        </div>
    </div>
</dialog>
<?= $this->endSection() ?>