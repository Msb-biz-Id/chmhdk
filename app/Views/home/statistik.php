<?= $this->extend('layouts/app') ?>

<?php 
$siteName = $siteSettings['site_name'] ?? 'ITB Tuban';
$logoPath = $siteSettings['logo_path'] ?? 'img/logoitb.png';
$footerAbout = $siteSettings['footer_about'] ?? 'Sistem informasi pengaduan terpadu untuk civitas akademika dan masyarakat umum.';
$contactAddress = $siteSettings['contact_address'] ?? 'Jl. Raya Perbon, Kec. Tuban, Kabupaten Tuban, Jawa Timur';
$contactEmail = $siteSettings['contact_email'] ?? 'info@itbtuban.ac.id';
$contactWebsite = $siteSettings['contact_website'] ?? 'https://itbtuban.ac.id';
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
                <a href="<?= base_url() ?>#tentang" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-building-columns mr-2"></i>Tentang
                </a>
                <a href="<?= base_url() ?>#layanan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-concierge-bell mr-2"></i>Layanan
                </a>
                <a href="<?= base_url() ?>#jurusan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-graduation-cap mr-2"></i>Jurusan
                </a>
                <a href="<?= base_url() ?>#form-pengaduan" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-paper-plane mr-2"></i>Pengaduan
                </a>
                <a href="<?= base_url('statistik') ?>" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all font-medium">
                    <i class="fas fa-chart-pie mr-2"></i>Statistik
                </a>
            </nav>
            
            <!-- CTA Buttons -->
            <div id="headerCta" class="hidden lg:flex items-center space-x-3">
                <a href="<?= base_url('auth/login') ?>" id="btnMasuk" class="inline-flex items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white h-10 px-5 text-sm font-medium hover:bg-white/20 transition-all">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </a>
                <a href="<?= base_url('auth/register') ?>" id="btnDaftar" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-white h-10 px-5 text-sm font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-105 transition-all">
                    <i class="fas fa-user-plus mr-2"></i>Daftar
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg hover:bg-white/10 transition-colors">
                <i id="mobileMenuIcon" class="fas fa-bars text-xl text-white"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="lg:hidden mt-4 hidden">
            <div class="bg-slate-800/95 backdrop-blur-xl rounded-2xl border border-slate-700 p-4 space-y-2 shadow-xl">
                <a href="<?= base_url() ?>#tentang" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-building-columns w-6"></i>Tentang
                </a>
                <a href="<?= base_url() ?>#layanan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-concierge-bell w-6"></i>Layanan
                </a>
                <a href="<?= base_url() ?>#jurusan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-graduation-cap w-6"></i>Jurusan
                </a>
                <a href="<?= base_url() ?>#form-pengaduan" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-paper-plane w-6"></i>Pengaduan
                </a>
                <a href="<?= base_url('statistik') ?>" class="flex items-center px-4 py-3 text-white hover:bg-emerald-500/20 hover:text-emerald-400 rounded-lg transition">
                    <i class="fas fa-chart-pie w-6"></i>Statistik
                </a>
                <hr class="border-slate-600 my-2">
                <a href="<?= base_url('auth/login') ?>" class="flex items-center justify-center px-4 py-3 bg-slate-700 text-white rounded-lg font-medium hover:bg-slate-600 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </a>
                <a href="<?= base_url('auth/register') ?>" class="flex items-center justify-center px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Hero Section - 100% Aligned with Homepage -->
<section class="relative min-h-[75vh] flex items-center justify-center overflow-hidden pt-32 pb-24 group/hero">
    <!-- Main Background Image with Exact Overlay Sync -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transition-transform duration-[4000ms] ease-out group-hover/hero:scale-110" 
             style="background-image: url('<?= base_url('bg/img.png') ?>');">
        </div>
        <!-- Exact Multi-layer Overlay Sync -->
        <div class="absolute inset-0 bg-slate-950/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/80 via-transparent to-transparent hidden lg:block"></div>
    </div>
    
    <!-- Subtle Grid Sync -->
    <div class="absolute inset-0 opacity-[0.05] z-[1]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <!-- Precise Badge Sync -->
            <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-500/10 backdrop-blur-md border border-emerald-500/20 text-emerald-300 text-[10px] font-bold uppercase tracking-[0.2em] animate-fade-in-down">
                <span class="relative flex h-2 w-2 mr-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Data Akuntabilitas Publik
            </div>
            
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white leading-tight drop-shadow-2xl">
                Statistik <span class="bg-gradient-to-r from-emerald-300 via-cyan-300 to-blue-300 bg-clip-text text-transparent">Transparansi</span>
            </h1>
            
            <p class="text-base sm:text-lg text-white/80 max-w-2xl mx-auto leading-relaxed font-medium drop-shadow-md">
                Penyajian data pengaduan secara real-time dan akurat untuk mendukung ekosistem kampus yang lebih transparan.
            </p>
        </div>
    </div>
    
    <!-- Smooth Transition Gradient to Next Section (Matching index.php flow) -->
    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-gray-50/100 to-transparent"></div>
</section>

<!-- Stats Dashboard Section - Clean & Solid (No Blur/Overlap) -->
<section class="relative z-20 py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 max-w-6xl mx-auto -mt-24">
            <!-- Total -->
            <div class="group/card bg-white rounded-3xl p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-blue-500/20">
                    <i class="fas fa-layer-group text-white text-lg"></i>
                </div>
                <h4 class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mb-1">Total Masuk</h4>
                <div class="text-3xl font-black text-gray-900"><?= number_format($stats['total_all'] ?? 0) ?></div>
            </div>

            <!-- Menunggu -->
            <div class="group/card bg-white rounded-3xl p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-amber-500/20">
                    <i class="fas fa-hourglass-half text-white text-lg"></i>
                </div>
                <h4 class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mb-1">Menunggu</h4>
                <div class="text-3xl font-black text-gray-900"><?= number_format($stats['total_pending'] ?? 0) ?></div>
            </div>

            <!-- Dalam Proses -->
            <div class="group/card bg-white rounded-3xl p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-cyan-500/20">
                    <i class="fas fa-sync-alt fa-spin text-white text-lg"></i>
                </div>
                <h4 class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mb-1">Diproses</h4>
                <div class="text-3xl font-black text-gray-900"><?= number_format($stats['total_proses'] ?? 0) ?></div>
            </div>

            <!-- Berhasil Selesai -->
            <div class="group/card bg-white rounded-3xl p-6 hover:shadow-xl transition-all duration-500 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4 group-hover/card:scale-110 transition-transform shadow-lg shadow-emerald-500/20">
                    <i class="fas fa-check-double text-white text-lg"></i>
                </div>
                <h4 class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mb-1">Tertangani</h4>
                <div class="text-3xl font-black text-emerald-600"><?= number_format($stats['total_selesai'] ?? 0) ?></div>
            </div>
        </div>

        <!-- Data Visualization Grid - Sync with index.php Layout -->
        <div class="grid lg:grid-cols-2 gap-8 mt-12">
            <!-- Chart Container 1 -->
            <div class="bg-white rounded-[2.5rem] p-10 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-500">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 border border-emerald-100">
                        <i class="fas fa-chart-pie text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 tracking-tight">Status Pengaduan</h3>
                        <p class="text-gray-500 text-xs mt-1">Distribusi penanganan pengaduan</p>
                    </div>
                </div>
                <div id="publicStatusChart" class="min-h-[380px]"></div>
            </div>
            
            <!-- Chart Container 2 -->
            <div class="bg-white rounded-[2.5rem] p-10 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-500">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 border border-blue-100">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 tracking-tight">Kategori Pelapor</h3>
                        <p class="text-gray-500 text-xs mt-1">Perbandingan sumber delegasi aspirasi</p>
                    </div>
                </div>
                <div id="publicComparisonChart" class="min-h-[380px]"></div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-slate-900 pt-20 pb-10">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-12 mb-16">
            <!-- Brand -->
            <div class="col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <img src="<?= base_url($logoPath) ?>" alt="<?= esc($siteName) ?>" class="h-12 w-12 object-contain brightness-0 invert">
                    <span class="text-xl font-bold text-white">ITB Tuban</span>
                </div>
                <p class="text-gray-400 mb-6 max-w-sm leading-relaxed">
                    Sistem informasi pengaduan terpadu untuk civitas akademika dan masyarakat umum. Transparan, responsif, dan terpercaya.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:bg-emerald-500 hover:text-white transition-all transform hover:scale-110">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:bg-pink-500 hover:text-white transition-all transform hover:scale-110">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:bg-red-500 hover:text-white transition-all transform hover:scale-110">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:bg-blue-400 hover:text-white transition-all transform hover:scale-110">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h5 class="text-white font-semibold mb-6">Akses Cepat</h5>
                <?php
                // Try to get quick links from SettingsModel, fallback to defaults
                try {
                    $settingsModel = new \App\Models\SettingsModel();
                    $quickLinks = $settingsModel->getQuickAccessLinks();
                } catch (\Throwable $e) {
                    // Fallback if table doesn't exist yet or model error
                    $quickLinks = [
                        ['name' => 'Home', 'url' => base_url(), 'icon' => 'fas fa-home'],
                        ['name' => 'Tentang', 'url' => base_url('#tentang'), 'icon' => 'fas fa-info-circle'],
                        ['name' => 'Layanan', 'url' => base_url('#layanan'), 'icon' => 'fas fa-concierge-bell'],
                        ['name' => 'Jurusan', 'url' => base_url('#jurusan'), 'icon' => 'fas fa-graduation-cap'],
                        ['name' => 'Pengaduan', 'url' => base_url('#form-pengaduan'), 'icon' => 'fas fa-paper-plane'],
                        ['name' => 'Statistik', 'url' => base_url('statistik'), 'icon' => 'fas fa-chart-pie'],
                    ];
                }
                ?>
                <ul class="space-y-3">
                    <?php foreach ($quickLinks as $link): ?>
                    <li><a href="<?= base_url(str_replace(base_url(), '', $link['url'])) ?>" class="text-gray-400 hover:text-white transition-colors flex items-center"><i class="<?= esc($link['icon']) ?> w-5 mr-2"></i><?= esc($link['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h5 class="text-white font-semibold mb-6">Kontak</h5>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt w-5 mr-2 mt-1 text-blue-400"></i>
                        <span><?= esc($contactAddress) ?></span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope w-5 mr-2 text-blue-400"></i>
                        <span><?= esc($contactEmail) ?></span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-external-link-alt w-5 mr-2 text-blue-400"></i>
                        <a href="<?= esc($contactWebsite) ?>" target="_blank" class="hover:text-white transition-colors"><?= parse_url($contactWebsite, PHP_URL_HOST) ?></a>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Status Chart
        const statusOptions = {
            series: [<?= $stats['total_pending'] ?>, <?= $stats['total_proses'] ?>, <?= $stats['total_selesai'] ?>],
            chart: {
                type: 'donut',
                height: 380,
                fontFamily: 'Inter, sans-serif'
            },
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            colors: ['#F59E0B', '#06b6d4', '#10B981'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '14px',
                                fontFamily: 'Inter, sans-serif',
                                color: '#64748b',
                                offsetY: -10
                            },
                            value: {
                                show: true,
                                fontSize: '30px',
                                fontFamily: 'Inter, sans-serif',
                                fontWeight: 700,
                                color: '#0f172a',
                                offsetY: 16,
                                formatter: function (val) {
                                    return val
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '14px',
                                fontFamily: 'Inter, sans-serif',
                                color: '#64748b',
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => {
                                        return a + b
                                    }, 0)
                                }
                            }
                        }
                    }
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: false
            },
            legend: {
                position: 'bottom',
                fontFamily: 'Inter, sans-serif',
                markers: {
                    radius: 12
                }
            }
        };
        
        new ApexCharts(document.querySelector("#publicStatusChart"), statusOptions).render();
        
        // Bar Chart
        const comparisonOptions = {
            series: [{
                name: 'Jumlah Pengaduan',
                data: [<?= $stats['total_mahasiswa'] ?>, <?= $stats['total_umum'] ?>]
            }],
            chart: {
                type: 'bar',
                height: 320,
                fontFamily: 'Inter, sans-serif',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    borderRadius: 12,
                    borderRadiusApplication: 'end'
                },
            },
            colors: ['#10B981'],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: "vertical",
                    shadeIntensity: 0.25,
                    gradientToColors: ['#14B8A6'],
                    inverseColors: false,
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100]
                }
            },
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '14px',
                    fontWeight: 'bold'
                },
                offsetY: -5
            },
            xaxis: {
                categories: ['Mahasiswa', 'Umum'],
                labels: {
                    style: {
                        fontSize: '13px',
                        fontWeight: 600
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            grid: {
                borderColor: '#E5E7EB',
                strokeDashArray: 5
            }
        };
        
        new ApexCharts(document.querySelector("#publicComparisonChart"), comparisonOptions).render();
    });

    // Mobile menu toggle
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
    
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
</script>
<?= $this->endSection() ?>
