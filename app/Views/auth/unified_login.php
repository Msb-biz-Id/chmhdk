<?= $this->extend('layouts/auth') ?>

<?= $this->section('logo') ?>
<a href="<?= base_url() ?>" class="inline-flex items-center space-x-3 group">
    <img src="<?= base_url('img/logoitb.png') ?>" alt="Logo" class="h-12 w-12 object-contain">
    <div class="text-left">
        <h1 class="text-lg font-bold text-gray-900">ITB Tuban</h1>
        <p class="text-gray-500 text-xs">Sistem Pengaduan</p>
    </div>
</a>
<?= $this->endSection() ?>

<?php $this->setData(['formTitle' => 'Masuk', 'formSubtitle' => 'Masukkan kredensial Anda']) ?>

<?= $this->section('side') ?>
<h2 class="text-3xl xl:text-4xl font-bold tracking-tight">Masuk ke Sistem Pengaduan</h2>
<p class="mt-4 text-sm leading-relaxed text-gray-400">
    Satu pintu untuk mahasiswa, lembaga, rektorat, dan administrator. Gunakan akun yang diberikan admin atau akun mahasiswa yang sudah terdaftar.
</p>

<div class="mt-10 space-y-4">
    <div class="rounded-xl border border-gray-800 bg-gray-800/60 p-4">
        <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400">Butuh bantuan akun?</p>
        <p class="mt-2 text-xs leading-relaxed text-gray-300">
            Klik tombol <span class="font-semibold text-white">Bantuan Login</span> di pojok kanan bawah untuk melihat daftar akun demo dan masuk otomatis.
            Lupa password? Gunakan tautan <span class="font-semibold text-white">Lupa password?</span> di formulir.
        </p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('form') ?>
<div class="text-center mb-5 hidden lg:block">
    <h2 class="text-lg font-semibold text-gray-900">Masuk</h2>
    <p class="text-gray-500 text-sm mt-1">Masukkan kredensial Anda</p>
</div>

<form method="POST" action="<?= base_url('auth/login') ?>" class="space-y-5" autocomplete="on" id="login-form">
    <?= csrf_field() ?>
    
    <!-- Username -->
    <div class="space-y-2">
        <label for="username" class="text-sm font-medium text-gray-700">Username / NIM / Email</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-user text-gray-400"></i>
            </div>
            <input type="text" id="username" name="username" value="<?= old('username') ?>" required autofocus autocomplete="username"
                class="flex h-11 w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 text-gray-900 placeholder:text-gray-400 focus:border-gray-500 focus:outline-none focus:ring-1 focus:ring-gray-500 transition-all"
                placeholder="Username, NIM, atau Email">
        </div>
    </div>

    <!-- Password -->
    <div class="space-y-2">
        <label for="password" class="text-sm font-medium text-gray-700">Password</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-lock text-gray-400"></i>
            </div>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                class="flex h-11 w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 text-gray-900 placeholder:text-gray-400 focus:border-gray-500 focus:outline-none focus:ring-1 focus:ring-gray-500 transition-all"
                placeholder="••••••••">
        </div>
    </div>

    <!-- Remember & Forgot -->
    <div class="flex items-center justify-between">
        <label class="flex items-center text-sm text-gray-600 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-gray-600 focus:ring-gray-500">
            <span class="ml-2">Ingat saya</span>
        </label>
        <a href="<?= base_url('auth/forgot-password') ?>" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
            Lupa password?
        </a>
    </div>

    <!-- Turnstile Widget -->
    <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
    <div class="flex justify-center py-2">
        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>" data-theme="light"></div>
    </div>
    <?php endif; ?>

    <!-- Submit Button -->
    <button type="submit" id="login-submit" class="w-full inline-flex items-center justify-center rounded-lg bg-gray-900 text-white h-11 px-6 text-sm font-medium hover:bg-gray-800 transition-colors disabled:opacity-60 disabled:cursor-wait">
        <i class="fas fa-sign-in-alt mr-2"></i>
        <span>Masuk</span>
    </button>
</form>

<!-- Register Link -->
<div class="mt-5 pt-5 border-t border-gray-100 text-center">
    <p class="text-sm text-gray-600">
        Belum punya akun?
        <a href="<?= base_url('auth/register') ?>" class="text-gray-900 font-medium hover:underline transition-colors">
            Daftar Mahasiswa
        </a>
    </p>
</div>

<!-- Floating Login Help -->
<button type="button" id="login-help-fab" aria-expanded="false" aria-controls="login-help-panel"
    class="fixed bottom-5 right-5 z-50 inline-flex items-center gap-2 rounded-full bg-gray-900 text-white px-4 py-3 text-sm font-medium shadow-lg hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-400 transition-colors">
    <i class="fas fa-circle-question"></i>
    <span>Bantuan Login</span>
</button>

<div id="login-help-panel" role="dialog" aria-label="Bantuan Login"
    class="hidden fixed bottom-20 right-5 z-50 w-[calc(100vw-2.5rem)] max-w-sm max-h-[70vh] overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-2xl">
    <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-4 py-3">
        <p class="inline-flex items-center text-sm font-semibold text-gray-800">
            <i class="fas fa-circle-question mr-2 text-gray-400"></i>
            Bantuan Login
        </p>
        <button type="button" id="login-help-close" aria-label="Tutup Bantuan Login"
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800 transition-colors">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="p-4 space-y-3 text-xs text-gray-600">
        <p class="text-[11px] text-gray-500">
            Klik salah satu akun untuk mengisi formulir dan masuk otomatis. Semua password demo memakai akhiran <span class="font-mono">2024!</span>.
        </p>

        <div class="rounded-lg border border-gray-200 p-3 space-y-2">
            <p class="font-semibold text-gray-800 flex items-center gap-1.5">
                <i class="fas fa-shield-halved text-gray-400"></i>
                Superadmin
            </p>
            <button type="button" class="help-login-btn group w-full flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors"
                data-username="superadmin" data-password="Superadmin2024!">
                <span class="font-mono text-[11px] text-gray-700">superadmin<br><span class="text-gray-500">Superadmin2024!</span></span>
                <span class="text-[10px] font-semibold text-gray-500 group-hover:text-gray-900 whitespace-nowrap">Masuk &rarr;</span>
            </button>
            <p class="text-[10px] text-gray-500">Email: superadmin@itbtuban.ac.id</p>
        </div>

        <div class="rounded-lg border border-gray-200 p-3 space-y-2">
            <p class="font-semibold text-gray-800 flex items-center gap-1.5">
                <i class="fas fa-building-columns text-gray-400"></i>
                Rektorat
            </p>
            <button type="button" class="help-login-btn group w-full flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors"
                data-username="rektorat" data-password="Rektorat2024!">
                <span class="font-mono text-[11px] text-gray-700">rektorat<br><span class="text-gray-500">Rektorat2024!</span></span>
                <span class="text-[10px] font-semibold text-gray-500 group-hover:text-gray-900 whitespace-nowrap">Masuk &rarr;</span>
            </button>
            <p class="text-[10px] text-gray-500">Email: rektorat@itbtuban.ac.id</p>
        </div>

        <div class="rounded-lg border border-gray-200 p-3 space-y-2">
            <p class="font-semibold text-gray-800 flex items-center gap-1.5">
                <i class="fas fa-building text-gray-400"></i>
                Lembaga
                <span class="font-normal text-[10px] text-gray-500">(password sama: Lembaga2024!)</span>
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="help-login-btn rounded-md border border-gray-200 bg-gray-50 px-2.5 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors" data-username="baak" data-password="Lembaga2024!">
                    <span class="block font-mono text-[11px] text-gray-700">baak</span>
                    <span class="block text-[9px] text-gray-500 truncate">BAAK</span>
                </button>
                <button type="button" class="help-login-btn rounded-md border border-gray-200 bg-gray-50 px-2.5 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors" data-username="kemahasiswaan" data-password="Lembaga2024!">
                    <span class="block font-mono text-[11px] text-gray-700">kemahasiswaan</span>
                    <span class="block text-[9px] text-gray-500 truncate">Kemahasiswaan</span>
                </button>
                <button type="button" class="help-login-btn rounded-md border border-gray-200 bg-gray-50 px-2.5 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors" data-username="keuangan" data-password="Lembaga2024!">
                    <span class="block font-mono text-[11px] text-gray-700">keuangan</span>
                    <span class="block text-[9px] text-gray-500 truncate">Keuangan</span>
                </button>
                <button type="button" class="help-login-btn rounded-md border border-gray-200 bg-gray-50 px-2.5 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors" data-username="perpustakaan" data-password="Lembaga2024!">
                    <span class="block font-mono text-[11px] text-gray-700">perpustakaan</span>
                    <span class="block text-[9px] text-gray-500 truncate">Perpustakaan</span>
                </button>
                <button type="button" class="help-login-btn rounded-md border border-gray-200 bg-gray-50 px-2.5 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors" data-username="it" data-password="Lembaga2024!">
                    <span class="block font-mono text-[11px] text-gray-700">it</span>
                    <span class="block text-[9px] text-gray-500 truncate">IT Support</span>
                </button>
            </div>
            <p class="text-[10px] text-gray-500">Email: <span class="font-mono">username@itbtuban.ac.id</span></p>
        </div>

        <div class="rounded-lg border border-gray-200 p-3 space-y-2">
            <p class="font-semibold text-gray-800 flex items-center gap-1.5">
                <i class="fas fa-user-graduate text-gray-400"></i>
                Mahasiswa
            </p>
            <button type="button" class="help-login-btn group w-full flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-left hover:border-gray-400 hover:bg-gray-100 transition-colors"
                data-username="20240001" data-password="Mahasiswa2024!">
                <span class="font-mono text-[11px] text-gray-700">20240001<br><span class="text-gray-500">Mahasiswa2024!</span></span>
                <span class="text-[10px] font-semibold text-gray-500 group-hover:text-gray-900 whitespace-nowrap">Masuk &rarr;</span>
            </button>
            <p class="text-[10px] text-gray-500">Email: mahasiswa@itbtuban.ac.id</p>
        </div>

        <div class="rounded-lg bg-amber-50 border border-amber-200 p-3 text-[11px] text-amber-800">
            <p class="font-semibold flex items-center gap-1.5">
                <i class="fas fa-triangle-exclamation"></i>
                Keamanan
            </p>
            <p class="mt-1 leading-relaxed">Akun di atas adalah akun hasil seed. Segera ganti password melalui menu profil setelah login.</p>
        </div>

        <p id="login-help-status" class="hidden rounded-lg bg-gray-100 px-3 py-2 text-[11px] text-gray-700"></p>
    </div>
</div>

<script>
    (function () {
        var fab = document.getElementById('login-help-fab');
        var panel = document.getElementById('login-help-panel');
        var closeBtn = document.getElementById('login-help-close');
        var statusEl = document.getElementById('login-help-status');
        var form = document.getElementById('login-form');
        var submitBtn = document.getElementById('login-submit');

        function setOpen(open) {
            if (!panel || !fab) return;
            panel.classList.toggle('hidden', !open);
            fab.setAttribute('aria-expanded', String(open));
        }

        if (fab && panel) {
            fab.addEventListener('click', function () {
                setOpen(panel.classList.contains('hidden'));
            });
        }
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
            });
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });

        function showStatus(message, isError) {
            if (!statusEl) return;
            statusEl.textContent = message;
            statusEl.classList.remove('hidden', 'bg-gray-100', 'bg-red-50', 'text-red-700');
            statusEl.classList.add(isError ? 'text-red-700' : 'bg-gray-100');
            if (isError) statusEl.classList.add('bg-red-50');
        }

        function submitAutoLogin() {
            var widget = document.querySelector('.cf-turnstile');
            var tokenInput = form.querySelector('[name="cf-turnstile-response"]');

            if (!widget) {
                form.submit();
                return;
            }

            var attempts = 0;
            var maxAttempts = 60;

            var timer = setInterval(function () {
                attempts++;
                if (tokenInput && tokenInput.value) {
                    clearInterval(timer);
                    form.submit();
                    return;
                }
                if (attempts >= maxAttempts) {
                    clearInterval(timer);
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('cursor-wait');
                    }
                    showStatus('Verifikasi keamanan belum selesai. Klik tombol Masuk secara manual.', true);
                }
            }, 250);
        }

        document.querySelectorAll('.help-login-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var username = btn.getAttribute('data-username');
                var password = btn.getAttribute('data-password');
                var usernameEl = document.getElementById('username');
                var passwordEl = document.getElementById('password');

                if (!usernameEl || !passwordEl || !form) return;

                usernameEl.value = username;
                passwordEl.value = password;
                usernameEl.dispatchEvent(new Event('input', { bubbles: true }));
                passwordEl.dispatchEvent(new Event('input', { bubbles: true }));

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('cursor-wait');
                    submitBtn.querySelector('span').textContent = 'Memproses...';
                }

                showStatus('Masuk sebagai ' + username + '...', false);
                submitAutoLogin();
            });
        });
    })();
</script>
<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<a href="<?= base_url() ?>" class="inline-flex items-center text-gray-500 hover:text-gray-700 text-sm transition-colors">
    <i class="fas fa-arrow-left mr-2"></i>
    Kembali ke Beranda
</a>
<?= $this->endSection() ?>
