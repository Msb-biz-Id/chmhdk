<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="min-h-screen grid lg:grid-cols-2 bg-background">
    <!-- Left Column: Branding & Help -->
    <div class="hidden lg:flex flex-col justify-between bg-zinc-950 text-white p-10 xl:p-14">
        <div>
            <a href="<?= base_url() ?>" class="inline-flex items-center space-x-3">
                <img src="<?= base_url('img/logoitb.png') ?>" alt="Logo ITB Tuban" class="h-11 w-11 object-contain rounded-lg bg-white p-1">
                <div class="text-left">
                    <h1 class="text-base font-semibold tracking-tight text-white">ITB Tuban</h1>
                    <p class="text-zinc-400 text-xs">Sistem Pengaduan</p>
                </div>
            </a>

            <div class="mt-12">
                <?= $this->renderSection('side') ?>
            </div>
        </div>

        <p class="text-xs text-zinc-500">&copy; <?= date('Y') ?> Institut Teknologi dan Bisnis Tuban</p>
    </div>

    <!-- Right Column: Form -->
    <div class="flex items-center justify-center py-8 px-4 sm:px-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-6 lg:hidden">
                <?= $this->renderSection('logo') ?>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i class="fas fa-circle-check"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="rounded-xl border bg-card p-6 shadow-sm sm:p-8">
                <?= $this->renderSection('form') ?>
            </div>

            <div class="mt-4 text-center">
                <?= $this->renderSection('footer') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
