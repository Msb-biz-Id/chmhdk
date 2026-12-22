<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>400 - Bad Request | Pengaduan ITB Tuban</title>    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 to-orange-50 flex items-center justify-center p-6">
    <div class="max-w-lg w-full text-center">
        <!-- Icon -->
        <div class="relative mb-8">
            <h1 class="text-[120px] font-bold text-orange-100 leading-none select-none">400</h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-28 h-28 bg-orange-500 rounded-full flex items-center justify-center shadow-xl">
                    <i class="fas fa-ban text-white text-4xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-3">Permintaan Tidak Valid</h2>
            <p class="text-slate-500 mb-6">
                Maaf, permintaan Anda tidak dapat diproses. Silakan periksa kembali dan coba lagi.
            </p>
            
            <?php if (ENVIRONMENT !== 'production' && !empty($message)): ?>
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6 text-left">
                <p class="text-orange-800 text-sm font-mono"><?= esc($message) ?></p>
            </div>
            <?php endif; ?>
            
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/" class="inline-flex items-center justify-center rounded-lg bg-blue-500 text-white h-11 px-6 font-medium shadow hover:bg-blue-600 transition-colors">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
                <button onclick="history.back()" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 h-11 px-6 font-medium hover:bg-slate-50 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </button>
            </div>
        </div>
        
        <!-- Footer -->
        <p class="mt-8 text-slate-400 text-sm">
            &copy; <?= date('Y') ?> Institut Teknologi dan Bisnis Tuban
        </p>
    </div>
</body>
</html>
