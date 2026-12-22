<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-card border-r border-border transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
        <div class="flex items-center justify-between h-16 px-4 border-b border-border bg-gradient-to-r from-primary to-blue-700">
            <div class="flex items-center space-x-3">
                <img src="<?= base_url('img/logoitb.png') ?>" alt="Logo" class="h-10 w-10 object-contain">
                <span class="text-lg font-bold text-white">ITB Tuban</span>
            </div>
            <button id="closeSidebar" class="lg:hidden text-white/80 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="mt-6 px-3 space-y-1">
            <?= $this->renderSection('sidebar') ?>
        </nav>
        
        <div class="absolute bottom-0 left-0 right-0 p-4">
            <?= $this->renderSection('sidebar_footer') ?>
        </div>
    </aside>
    
    <!-- Main Content -->
    <div class="flex-1 lg:ml-64">
        <!-- Header -->
        <header class="sticky top-0 z-40 flex items-center justify-between h-16 px-4 lg:px-6 border-b border-border bg-card/95 backdrop-blur supports-[backdrop-filter]:bg-card/60">
            <div class="flex items-center space-x-4">
                <button id="openSidebar" class="lg:hidden p-2 rounded-md hover:bg-accent">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-xl font-semibold text-foreground"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
            </div>
            <div class="flex items-center space-x-3">
                <span class="text-sm text-muted-foreground hidden sm:block">
                    <?= esc(session()->get($rolePrefix . '_nama') ?? 'User') ?>
                </span>
                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center">
                    <i class="fas fa-user text-primary-foreground text-sm"></i>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <main class="p-4 lg:p-6">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div data-auto-dismiss class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex items-center transition-all duration-300">
                    <i class="fas fa-check-circle mr-3"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div data-auto-dismiss class="mb-4 p-4 rounded-lg bg-destructive/10 border border-destructive/20 text-destructive flex items-center transition-all duration-300">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('errors')): ?>
                <div data-auto-dismiss class="mb-4 p-4 rounded-lg bg-destructive/10 border border-destructive/20 text-destructive transition-all duration-300">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-circle mr-3"></i>
                        <span class="font-medium">Terjadi kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside ml-6 text-sm">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?= $this->renderSection('main') ?>
        </main>
    </div>
</div>

<script>
    // Mobile sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');
    
    openBtn?.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
    });
    
    closeBtn?.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
    });
    
    // Close sidebar on resize to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            sidebar.classList.remove('-translate-x-full');
        }
    });
</script>
<?= $this->endSection() ?>
