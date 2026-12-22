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
<body class="min-h-screen bg-gradient-to-br from-slate-50 to-red-50 flex items-center justify-center p-6">
    <div class="max-w-2xl w-full text-center">
        <!-- Error Icon -->
        <div class="mb-8">
            <div class="w-24 h-24 bg-red-500 rounded-full flex items-center justify-center mx-auto shadow-xl">
                <i class="fas fa-exclamation-triangle text-white text-4xl"></i>
            </div>
        </div>
        
        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-3">Terjadi Kesalahan</h2>
            <p class="text-slate-500 mb-6">
                Maaf, terjadi kesalahan pada sistem. Tim kami telah diberitahu dan sedang menangani masalah ini.
            </p>
            
            <?php if (ENVIRONMENT !== 'production'): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 text-left overflow-x-auto">
                <p class="text-red-800 font-semibold mb-2"><?= esc($title) ?></p>
                <p class="text-red-700 text-sm font-mono whitespace-pre-wrap"><?= esc($message) ?></p>
                
                <?php if (!empty($file) && !empty($line)): ?>
                <div class="mt-3 pt-3 border-t border-red-200">
                    <p class="text-red-600 text-xs">
                        <strong>File:</strong> <?= esc($file) ?><br>
                        <strong>Line:</strong> <?= esc($line) ?>
                    </p>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($trace)): ?>
                <?php if (is_array($trace)) { $trace = implode("\n", array_map(fn($t) => is_string($t) ? $t : json_encode($t), $trace)); } ?>
                <details class="mt-3 pt-3 border-t border-red-200">
                    <summary class="text-red-600 text-sm cursor-pointer font-medium">Stack Trace</summary>
                    <pre class="mt-2 text-xs text-red-700 overflow-x-auto"><?= esc($trace) ?></pre>
                </details>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/" class="inline-flex items-center justify-center rounded-lg bg-blue-500 text-white h-11 px-6 font-medium shadow hover:bg-blue-600 transition-colors">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
                <button onclick="location.reload()" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 h-11 px-6 font-medium hover:bg-slate-50 transition-colors">
                    <i class="fas fa-redo mr-2"></i>Coba Lagi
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
