<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Detail Pengaduan Umum', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<div class="flex items-center justify-between mb-6">
    <a href="<?= base_url('admin/pengaduan-umum') ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>
    <div class="flex gap-2">
        <a href="<?= base_url('admin/pengaduan-umum/' . $pengaduan['id'] . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
        <form id="delete-form-<?= $pengaduan['id'] ?>" action="<?= base_url('admin/pengaduan-umum/' . $pengaduan['id'] . '/delete') ?>" method="POST" class="inline">
            <?= csrf_field() ?>
            <button type="button" onclick="confirmDelete('<?= esc('Hapus Pengaduan?', 'js') ?>', '<?= esc('Pengaduan dari ' . $pengaduan['nama_pengirim'] . ' akan dihapus permanen.', 'js') ?>', 'delete-form-<?= $pengaduan['id'] ?>')" class="inline-flex items-center justify-center rounded-full bg-destructive/10 text-destructive h-7 px-3 text-[10px] font-bold hover:bg-destructive/20 transition-colors">
                <i class="fas fa-trash mr-1"></i>Hapus
            </button>
        </form>
        <span class="px-3 py-1 rounded-full text-xs font-bold <?= $pengaduan['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($pengaduan['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
            <?= strtoupper($pengaduan['status']) ?>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Complaint Card -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-6 border-b flex items-center justify-between bg-muted/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                        <?= strtoupper(esc(substr($pengaduan['nama_pengirim'], 0, 1))) ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-foreground"><?= esc($pengaduan['nama_pengirim']) ?></h3>
                        <p class="text-[10px] text-muted-foreground italic"><?= esc($pengaduan['email']) ?></p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">Waktu Kirim</p>
                    <p class="text-xs font-semibold"><?= date('H:i', strtotime($pengaduan['tanggal_pengaduan'])) ?> WIB</p>
                </div>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-foreground leading-relaxed mb-6">
                    <?= $pengaduan['isi_pengaduan'] ?>
                </div>

                <?php $files = attachments_list($pengaduan['lampiran'] ?? null); ?>
                <?php if ($files): ?>
                <div class="mt-6 p-4 bg-muted/30 rounded-lg border border-dashed">
                    <p class="text-xs font-bold text-foreground mb-2">Lampiran Umum (<?= count($files) ?>)</p>
                    <?= view('partials/attachments_list', ['files' => $files]) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Responses -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20">
                <h3 class="text-sm font-bold">Percakapan Publik</h3>
            </div>
            <div class="p-6">
                <?php if (empty($tanggapans)): ?>
                <div class="text-center py-12 opacity-40">
                    <i class="fas fa-envelope-open-text text-4xl mb-3"></i>
                    <p class="text-sm italic">Belum ada respon publik.</p>
                </div>
                <?php else: ?>
                <div class="space-y-6">
                    <?php foreach ($tanggapans as $t): ?>
                    <div class="flex gap-4 <?= $t['oleh_role'] === 'umum' ? '' : 'flex-row-reverse' ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm <?= $t['oleh_role'] === 'umum' ? 'bg-muted text-foreground' : 'bg-purple-600 text-white' ?>">
                            <i class="fas <?= $t['oleh_role'] === 'umum' ? 'fa-user' : 'fa-user-shield' ?> text-[10px]"></i>
                        </div>
                        <div class="flex-1 <?= $t['oleh_role'] === 'umum' ? '' : 'text-right' ?>">
                            <div class="flex items-center gap-2 mb-1 <?= $t['oleh_role'] === 'umum' ? '' : 'justify-end' ?>">
                                <span class="text-xs font-bold text-foreground">
                                    <?php 
                                        if ($t['oleh_role'] === 'umum') {
                                            echo esc($pengaduan['nama_pengirim']);
                                        } elseif ($t['oleh_role'] === 'admin') {
                                            echo 'Anda (Admin)';
                                        } elseif ($t['oleh_role'] === 'rektorat') {
                                            echo 'Rektorat';
                                        } else {
                                            echo esc($t['nama_lembaga'] ?? 'Lembaga');
                                        }
                                    ?>
                                </span>
                                <span class="text-[9px] text-muted-foreground"><?= date('d/m H:i', strtotime($t['created_at'])) ?></span>
                            </div>
                            <div class="p-3 rounded-2xl text-sm inline-block shadow-sm text-left max-w-full <?= $t['oleh_role'] === 'umum' ? 'bg-muted text-foreground rounded-tl-none' : 'bg-primary text-white rounded-tr-none' ?>">
                                <div class="prose prose-sm <?= $t['oleh_role'] === 'umum' ? '' : 'prose-invert' ?> max-w-none">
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

                <!-- Response Form -->
                <form method="POST" action="<?= base_url('admin/pengaduan-umum/' . $pengaduan['id'] . '/tanggapan') ?>" enctype="multipart/form-data" class="mt-8 pt-6 border-t space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="text-xs font-bold text-muted-foreground mb-2 block uppercase tracking-widest">Pesan Balasan</label>
                        <textarea name="tanggapan" rows="4" class="flex w-full rounded-xl border border-input bg-background px-4 py-3 text-sm focus:ring-2 focus:ring-primary shadow-sm transition-all ckeditor-active" placeholder="Tuliskan respon untuk pengirim umum..."></textarea>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 px-3 py-2 border rounded-lg text-xs font-bold cursor-pointer hover:bg-muted transition-colors bg-white shadow-sm">
                                <i class="fas fa-paperclip text-primary"></i>
                                <span>Lampiran</span>
                                <input type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" class="hidden" onchange="document.getElementById('umum-file-name').textContent = Array.from(this.files).map(f => f.name).join(', ');">
                            </label>
                            <span id="umum-file-name" class="text-[10px] text-muted-foreground italic truncate max-w-[150px]">No file</span>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground h-11 px-8 text-sm font-bold shadow-lg hover:shadow-primary/20 hover:scale-[1.02] transition-all">
                            <i class="fas fa-reply mr-2"></i>Kirim Respon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Status Card -->
        <div class="rounded-xl border bg-card shadow-sm p-6">
            <h4 class="text-xs font-bold text-muted-foreground uppercase tracking-widest mb-4">Pengaturan Status</h4>
            <form method="POST" action="<?= base_url('admin/pengaduan-umum/' . $pengaduan['id'] . '/update') ?>" class="space-y-4">
                <?= csrf_field() ?>
                <select name="status" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-primary font-bold">
                    <option value="dikirim" <?= $pengaduan['status'] === 'dikirim' ? 'selected' : '' ?>>DIKIRIM</option>
                    <option value="diproses" <?= $pengaduan['status'] === 'diproses' ? 'selected' : '' ?>>DIPROSES</option>
                    <option value="selesai" <?= $pengaduan['status'] === 'selesai' ? 'selected' : '' ?>>SELESAI</option>
                </select>
                <div class="space-y-2">
                    <label class="text-[10px] text-muted-foreground uppercase">Lembaga Tujuan</label>
                    <select name="target_lembaga_id" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-primary">
                        <option value="">- Belum ditentukan -</option>
                        <?php foreach (($lembagas ?? []) as $lembaga): ?>
                            <option value="<?= (int) $lembaga['id'] ?>" <?= (int) ($pengaduan['target_lembaga_id'] ?? 0) === (int) $lembaga['id'] ? 'selected' : '' ?>><?= esc($lembaga['nama_lembaga']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-foreground text-background h-10 text-sm font-bold hover:bg-foreground/90 transition-all">
                    Simpan Perubahan
                </button>
            </form>
        </div>

        <!-- History -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/10 font-bold text-sm">Update Log</div>
            <div class="p-6 relative">
                <div class="absolute left-[31px] top-6 bottom-6 w-0.5 bg-muted"></div>
                <div class="space-y-6 relative">
                    <?php if (empty($history)): ?>
                    <div class="text-center py-4 opacity-50 italic text-[11px]">
                        Belum ada riwayat.
                    </div>
                    <?php else: ?>
                    <?php foreach ($history as $h): ?>
                    <div class="flex items-start gap-4">
                        <div class="w-4 h-4 rounded-full border-2 border-primary bg-white z-10 flex items-center justify-center">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                        </div>
                        <div>
                            <span class="text-[11px] font-black text-foreground block"><?= strtoupper($h['status_to']) ?></span>
                            <span class="text-[9px] text-muted-foreground block"><?= date('d M, H:i', strtotime($h['created_at'])) ?></span>
                            <p class="text-[10px] mt-1 text-muted-foreground italic leading-tight"><?= esc($h['keterangan']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Additional Data -->
        <div class="rounded-xl border bg-card shadow-sm p-6">
            <h4 class="text-xs font-bold text-muted-foreground uppercase tracking-widest mb-3">Data Pengirim</h4>
            <div class="space-y-3">
                <div class="flex flex-col">
                    <span class="text-[10px] text-muted-foreground uppercase">Email</span>
                    <span class="text-xs font-bold truncate text-primary"><?= esc($pengaduan['email']) ?></span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] text-muted-foreground uppercase">Nomor HP</span>
                    <span class="text-xs font-bold"><?= esc($pengaduan['no_telp'] ?? '-') ?></span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] text-muted-foreground uppercase">Lembaga Tujuan</span>
                    <span class="text-xs font-bold"><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
