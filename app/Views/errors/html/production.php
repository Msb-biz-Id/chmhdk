<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terjadi Kesalahan | Pengaduan ITB Tuban</title>    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 to-amber-50 flex items-center justify-center p-6">
    <div class="max-w-lg w-full text-center">
        <!-- Icon -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-amber-500 rounded-full flex items-center justify-center mx-auto shadow-xl">
                <i class="fas fa-tools text-white text-4xl"></i>
            </div>
        </div>
        
        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-3">Sedang Dalam Perbaikan</h2>
            <p class="text-slate-500 mb-6">
                Sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/" class="inline-flex items-center justify-center rounded-lg bg-blue-500 text-white h-11 px-6 font-medium shadow hover:bg-blue-600 transition-colors">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <!-- Footer -->
        <p class="mt-8 text-slate-400 text-sm">
            &copy; <?= date('Y') ?> Institut Teknologi dan Bisnis Tuban
        </p>
    </div>
</body>
</html>
