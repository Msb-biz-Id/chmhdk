<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Jalan Buntu | Pengaduan ITB Tuban</title>
    <link rel="icon" href="<?= base_url('img/logoitb.png') ?>" type="image/x-icon">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="min-h-screen bg-background text-foreground font-sans flex items-center justify-center p-6">
    <div class="w-full max-w-xl">
        <div class="relative mb-8 text-center">
            <p class="font-mono text-[11px] uppercase tracking-[0.35em] text-muted-foreground">status &middot; 404</p>
            <h1 class="mt-2 font-mono text-7xl sm:text-8xl font-bold tracking-tighter text-foreground select-none">404</h1>
            <div class="mx-auto mt-2 h-px w-24 bg-border"></div>
        </div>

        <div class="rounded-xl border bg-card p-7 sm:p-9 shadow-sm">
            <h2 class="text-lg font-semibold tracking-tight">Jalan ini belum ada di peta.</h2>
            <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
                Yang Anda cari tidak ditemukan &mdash; mungkin salah ketik, sudah dipindahkan,
                atau memang belum pernah dibuat.
            </p>

            <div class="mt-6 rounded-lg border border-dashed bg-muted/40 p-4 font-mono text-xs leading-relaxed text-muted-foreground">
                <span class="text-emerald-600">//</span> ilmu itu amal, bukan senjata.<br>
                <span class="text-emerald-600">//</span> pakai untuk membangun, bukan merusak.<br>
                <span class="text-emerald-600">//</span> jangan bikin ulah &mdash; jejak selalu tertinggal.
            </div>

            <div class="mt-7 flex flex-col sm:flex-row gap-3">
                <a href="/" class="btn btn-primary flex-1">
                    <i class="fas fa-house text-xs"></i>Kembali ke Beranda
                </a>
                <button type="button" onclick="history.back()" class="btn btn-outline flex-1">
                    <i class="fas fa-arrow-left text-xs"></i>Halaman Sebelumnya
                </button>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-muted-foreground">
            &copy; <?= date('Y') ?> Institut Teknologi dan Bisnis Tuban
        </p>
    </div>
</body>
</html>
