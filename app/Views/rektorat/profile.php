<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Profil', 'rolePrefix' => 'rektorat']) ?>

<?= $this->section('main') ?>
<div class="max-w-xl mx-auto">
    <div class="rounded-3xl border bg-card shadow-2xl shadow-primary/5 overflow-hidden">
        <div class="p-8 border-b bg-muted/20 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary text-xl">
                <i class="fas fa-user-gear"></i>
            </div>
            <div>
                <h3 class="text-lg font-black uppercase tracking-tight text-foreground">Pengaturan Profil</h3>
                <p class="text-xs text-muted-foreground font-bold uppercase tracking-widest leading-none">Kelola Identitas Rektorat</p>
            </div>
        </div>
        
        <form method="POST" action="<?= base_url('rektorat/profile') ?>" class="p-8 space-y-6">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-muted-foreground px-1">Nama Lengkap <span class="text-destructive">*</span></label>
                    <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap', $rektorat['nama_lengkap'] ?? session()->get('rektorat_nama')) ?>" required 
                           class="flex h-12 w-full rounded-xl border border-input bg-background px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-primary/10 transition-all shadow-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-muted-foreground px-1">Username</label>
                    <input type="text" value="<?= session()->get('rektorat_username') ?>" disabled 
                           class="flex h-12 w-full rounded-xl border border-input bg-muted px-4 py-2 text-sm font-bold text-muted-foreground cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-muted-foreground px-1">Email Resmi</label>
                    <input type="email" name="email" value="<?= old('email', $rektorat['email'] ?? session()->get('rektorat_email') ?? '') ?>" required 
                           class="flex h-12 w-full rounded-xl border border-input bg-background px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="email@contoh.com">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-muted-foreground px-1">Jabatan Struktur</label>
                    <input type="text" name="jabatan" value="<?= old('jabatan', $rektorat['jabatan'] ?? session()->get('rektorat_jabatan') ?? '') ?>" 
                           class="flex h-12 w-full rounded-xl border border-input bg-background px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="Contoh: Rektor, Warek I">
                </div>
            </div>

            <div class="space-y-2 pt-4 border-t">
                <label class="text-[10px] font-black uppercase tracking-widest text-muted-foreground px-1">Keamanan (Ganti Password)</label>
                <input type="password" name="password" minlength="6" 
                       class="flex h-12 w-full rounded-xl border border-input bg-background px-4 py-2 text-sm font-medium focus:ring-4 focus:ring-primary/10 transition-all shadow-sm" placeholder="Masukkan password baru jika ingin mengganti">
                <p class="text-[10px] text-muted-foreground px-1 italic">Kosongkan jika tidak ingin mengubah password saat ini.</p>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-2xl bg-primary text-primary-foreground h-14 px-8 text-sm font-black shadow-xl shadow-primary/20 hover:scale-[1.01] active:scale-[0.99] transition-all">
                    <i class="fas fa-save mr-3"></i>SIMPAN PERUBAHAN
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>