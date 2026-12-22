<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Detail Pengaduan Mahasiswa', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<div class="flex items-center justify-between mb-6">
    <a href="<?= base_url('admin/pengaduan') ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>
    <div class="flex gap-2">
        <a href="<?= base_url('admin/pengaduan/' . $pengaduan['id'] . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
        <form id="delete-form-<?= $pengaduan['id'] ?>" action="<?= base_url('admin/pengaduan/' . $pengaduan['id'] . '/delete') ?>" method="POST" class="inline">
            <?= csrf_field() ?>
            <button type="button" onclick="confirmDelete('<?= esc('Hapus Pengaduan?', 'js') ?>', '<?= esc('Pengaduan dari ' . $pengaduan['nama_lengkap'] . ' akan dihapus permanen.', 'js') ?>', 'delete-form-<?= $pengaduan['id'] ?>')" class="inline-flex items-center justify-center rounded-full bg-destructive/10 text-destructive h-7 px-3 text-[10px] font-bold hover:bg-destructive/20 transition-colors">
                <i class="fas fa-trash mr-1"></i>Hapus
            </button>
        </form>
        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $pengaduan['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($pengaduan['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
            <?= strtoupper(esc($pengaduan['status'])) ?>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Pengaduan Content -->
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="p-6 border-b flex items-center justify-between">
                <h3 class="font-semibold text-lg italic">"<?= esc($pengaduan['nama_lengkap']) ?>"</h3>
                <span class="text-xs text-muted-foreground"><?= date('d M Y, H:i', strtotime($pengaduan['tanggal_pengaduan'])) ?></span>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-foreground leading-relaxed mb-6">
                    <?= $pengaduan['isi_pengaduan'] ?>
                </div>
                
                <?php $files = attachments_list($pengaduan['lampiran'] ?? null); ?>
                <?php if ($files): ?>
                <div class="p-4 bg-muted/30 rounded-lg border border-dashed">
                    <p class="text-xs font-bold text-foreground mb-2">Lampiran Pengadu (<?= count($files) ?>)</p>
                    <?= view('partials/attachments_list', ['files' => $files]) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Percakapan -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20">
                <h3 class="text-sm font-bold">Percakapan & Tanggapan</h3>
            </div>
            <div class="p-6">
                <?php if (empty($tanggapans)): ?>
                <div class="text-center py-10 opacity-50">
                    <i class="fas fa-comments text-4xl mb-3"></i>
                    <p class="text-sm italic">Belum ada respon untuk pengaduan ini.</p>
                </div>
                <?php else: ?>
                <div class="space-y-6">
                    <?php foreach ($tanggapans as $t): ?>
                    <div class="flex gap-4 <?= $t['oleh_role'] === 'mahasiswa' ? '' : 'flex-row-reverse' ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm <?= $t['oleh_role'] === 'mahasiswa' ? 'bg-primary text-white' : ($t['oleh_role'] === 'admin' ? 'bg-purple-600 text-white' : 'bg-blue-600 text-white') ?>">
                            <i class="fas <?= $t['oleh_role'] === 'mahasiswa' ? 'fa-user' : ($t['oleh_role'] === 'admin' ? 'fa-user-shield' : 'fa-building') ?> text-[10px]"></i>
                        </div>
                        <div class="flex-1 <?= $t['oleh_role'] === 'mahasiswa' ? '' : 'text-right' ?>">
                            <div class="flex items-center gap-2 mb-1 <?= $t['oleh_role'] === 'mahasiswa' ? '' : 'justify-end' ?>">
                                <span class="text-xs font-bold text-foreground">
                                    <?php if ($t['oleh_role'] === 'mahasiswa'): ?>
                                        <?= esc($pengaduan['nama_lengkap']) ?>
                                    <?php elseif ($t['oleh_role'] === 'admin'): ?>
                                        Anda (Admin)
                                    <?php elseif ($t['oleh_role'] === 'rektorat'): ?>
                                        Rektorat
                                    <?php else: ?>
                                        <?= esc($t['nama_lembaga'] ?? 'Lembaga') ?>
                                    <?php endif; ?>
                                </span>
                                <span class="text-[9px] text-muted-foreground"><?= date('d/m/y H:i', strtotime($t['created_at'])) ?></span>
                            </div>
                            <div class="p-3 rounded-2xl text-sm inline-block shadow-sm text-left max-w-full <?= $t['oleh_role'] === 'mahasiswa' ? 'bg-muted text-foreground rounded-tl-none' : 'bg-primary text-white rounded-tr-none' ?>">
                                <div class="prose prose-sm <?= $t['oleh_role'] === 'mahasiswa' ? '' : 'prose-invert' ?> max-w-none">
                                    <?= $t['tanggapan'] ?>
                                </div>
                                <?php $tFiles = attachments_list($t['lampiran'] ?? null); ?>
                                <?php if ($tFiles): ?>
                                    <div class="mt-3 pt-3 border-t space-y-1">
                                        <?= view('partials/attachments_list', ['files' => $tFiles, 'compact' => true]) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Admin Response Form -->
                <form method="POST" action="<?= base_url('admin/pengaduan/' . $pengaduan['id'] . '/tanggapan') ?>" enctype="multipart/form-data" class="mt-8 pt-6 border-t space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="text-xs font-bold text-muted-foreground mb-2 block uppercase tracking-widest">Berikan Tanggapan</label>
                        <textarea name="tanggapan" rows="4" class="flex w-full rounded-xl border border-input bg-background px-4 py-3 text-sm focus:ring-2 focus:ring-primary shadow-sm transition-all ckeditor-active" placeholder="Tuliskan respon resmi anda..."></textarea>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 px-3 py-2 border rounded-lg text-xs font-bold cursor-pointer hover:bg-muted transition-colors bg-white shadow-sm">
                                <i class="fas fa-paperclip text-primary"></i>
                                <span>Lampiran</span>
                                <input type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" class="hidden" onchange="document.getElementById('admin-file-name').textContent = Array.from(this.files).map(f => f.name).join(', ');">
                            </label>
                            <span id="admin-file-name" class="text-[10px] text-muted-foreground italic truncate max-w-[150px]">No file</span>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground h-11 px-8 text-sm font-bold shadow-lg hover:shadow-primary/20 hover:scale-[1.02] transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Tanggapan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Status Update -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20">
                <h3 class="font-bold text-sm">Update Status</h3>
            </div>
            <div class="p-6">
                <form method="POST" action="<?= base_url('admin/pengaduan/' . $pengaduan['id'] . '/status') ?>" class="space-y-4">
                    <?= csrf_field() ?>
                    <select name="status" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-primary">
                        <option value="dikirim" <?= $pengaduan['status'] === 'dikirim' ? 'selected' : '' ?>>DIKIRIM</option>
                        <option value="diproses" <?= $pengaduan['status'] === 'diproses' ? 'selected' : '' ?>>DIPROSES</option>
                        <option value="selesai" <?= $pengaduan['status'] === 'selesai' ? 'selected' : '' ?>>SELESAI</option>
                    </select>
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-md bg-foreground text-background h-10 text-sm font-medium hover:bg-foreground/90 transition-colors">
                        Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- History Timeline -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20 font-bold text-sm">
                Riwayat Perubahan
            </div>
            <div class="p-6 relative">
                <div class="absolute left-[31px] top-6 bottom-6 w-0.5 bg-muted"></div>
                <div class="space-y-6 relative">
                    <?php if (empty($history)): ?>
                    <div class="text-center py-4 opacity-50 italic text-[11px]">
                        Belum ada riwayat perubahan.
                    </div>
                    <?php else: ?>
                    <?php foreach ($history as $h): ?>
                    <div class="flex items-start gap-4">
                        <div class="w-4 h-4 rounded-full border-2 border-primary bg-white z-10 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                        </div>
                        <div>
                            <div class="flex flex-col">
                                <span class="text-[11px] font-black text-foreground"><?= strtoupper($h['status_to']) ?></span>
                                <span class="text-[9px] text-muted-foreground"><?= date('d M, H:i', strtotime($h['created_at'])) ?></span>
                            </div>
                            <p class="text-[11px] mt-1 text-muted-foreground bg-muted/50 p-1.5 rounded"><?= esc($h['keterangan']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Meta Info -->
        <div class="rounded-xl border bg-card shadow-sm p-6 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-muted flex items-center justify-center font-bold">
                    <?= strtoupper(substr($pengaduan['nama_lengkap'], 0, 1)) ?>
                </div>
                <div>
                    <p class="text-sm font-bold text-foreground"><?= esc($pengaduan['nama_lengkap']) ?></p>
                    <p class="text-[10px] text-muted-foreground"><?= esc($pengaduan['nim']) ?> - <?= esc($pengaduan['prodi']) ?></p>
                </div>
            </div>
            <div class="pt-4 border-t space-y-3">
                <div class="flex justify-between text-xs">
                    <span class="text-muted-foreground">Lembaga:</span>
                    <span class="font-bold text-primary truncate max-w-[150px]"><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-muted-foreground">Kontak:</span>
                    <span class="font-bold"><?= esc($pengaduan['email'] ?? '-') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
