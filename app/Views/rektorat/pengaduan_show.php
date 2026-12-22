<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Detail Pengaduan', 'rolePrefix' => 'rektorat']) ?>

<?= $this->section('main') ?>
<?php $type = (isset($pengaduan['nim']) && $pengaduan['nim']) ? 'mahasiswa' : 'umum'; ?>
<div class="flex items-center justify-between mb-6">
    <a href="<?= base_url('rektorat/pengaduan?type=' . $type) ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('rektorat/pengaduan/' . $pengaduan['id'] . '/' . $type . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('rektorat/pengaduan/' . $pengaduan['id'] . '/' . $type . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
    <span class="px-3 py-1 rounded-full text-xs font-black <?= $pengaduan['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($pengaduan['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
        <?= strtoupper($pengaduan['status']) ?>
    </span>    </div>    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Complaint Content -->
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="p-6 border-b flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold">
                        <?= strtoupper(substr($pengaduan['nama_lengkap'] ?? $pengaduan['nama_pengirim'], 0, 1)) ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-foreground"><?= esc($pengaduan['nama_lengkap'] ?? $pengaduan['nama_pengirim']) ?></h3>
                        <p class="text-[10px] text-muted-foreground">
                            <?= isset($pengaduan['nim']) ? esc($pengaduan['nim']) . ' - ' . esc($pengaduan['prodi'] ?? '') : esc($pengaduan['email']) ?>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-muted-foreground uppercase tracking-widest">Dikirim Pada</p>
                    <p class="text-xs font-bold"><?= date('d F Y, H:i', strtotime($pengaduan['tanggal_pengaduan'])) ?></p>
                </div>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-foreground leading-relaxed">
                    <?= $pengaduan['isi_pengaduan'] ?>
                </div>
                
                <?php $files = attachments_list($pengaduan['lampiran'] ?? null); ?>
                <?php if ($files): ?>
                <div class="mt-8 p-4 bg-muted/20 rounded-xl border border-dashed">
                    <p class="text-xs font-black text-foreground mb-2">File Lampiran (<?= count($files) ?>)</p>
                    <?= view('partials/attachments_list', ['files' => $files]) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chat / Responses -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/10 font-bold text-sm tracking-tight flex items-center gap-2">
                <i class="fas fa-comments text-primary"></i>
                Percakapan (<?= count($tanggapans) ?>)
            </div>
            <div class="p-6">
                <?php if (empty($tanggapans)): ?>
                <div class="text-center py-12 opacity-30">
                    <i class="fas fa-comment-slash text-5xl mb-4"></i>
                    <p class="text-sm italic">Belum ada respon untuk pengaduan ini.</p>
                </div>
                <?php else: ?>
                <div class="space-y-8">
                    <?php foreach ($tanggapans as $t): ?>
                    <?php $isPengadu = ($t['oleh_role'] === 'mahasiswa' || $t['oleh_role'] === 'umum'); ?>
                    <div class="flex gap-4 <?= $isPengadu ? '' : 'flex-row-reverse' ?>">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm <?= $isPengadu ? 'bg-primary text-white' : 'bg-indigo-600 text-white' ?>">
                            <i class="fas <?= $isPengadu ? 'fa-user' : 'fa-university' ?> text-xs"></i>
                        </div>
                        <div class="flex-1 <?= $isPengadu ? '' : 'text-right' ?>">
                            <div class="flex items-center gap-2 mb-1.5 <?= $isPengadu ? '' : 'justify-end' ?>">
                                <span class="text-xs font-black text-foreground uppercase tracking-tight">
                                    <?= $isPengadu ? esc($pengaduan['nama_lengkap'] ?? $pengaduan['nama_pengirim']) : 'Rektorat' ?>
                                </span>
                                <span class="text-[10px] text-muted-foreground"><?= date('H:i, d M', strtotime($t['created_at'])) ?></span>
                            </div>
                            <div class="p-4 rounded-2xl text-sm inline-block shadow-sm text-left max-w-full <?= $isPengadu ? 'bg-muted text-foreground rounded-tl-none border-l-4 border-primary' : 'bg-indigo-600 text-white rounded-tr-none' ?>">
                                <div class="prose prose-sm <?= $isPengadu ? '' : 'prose-invert' ?> max-w-none">
                                    <?= $t['tanggapan'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Response Form -->
                <form method="POST" action="<?= base_url('rektorat/pengaduan/' . $pengaduan['id'] . '/' . $type . '/tanggapan') ?>" enctype="multipart/form-data" class="mt-10 pt-8 border-t space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="text-xs font-black text-muted-foreground mb-3 block uppercase tracking-[0.2em] px-1">Tanggapan Rektorat</label>
                        <textarea name="tanggapan" rows="4" class="input min-h-[120px] w-full rounded-lg" placeholder="Berikan penjalasan atau respon terhadap pengaduan..."></textarea>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 px-4 py-2 border-2 border-dashed rounded-xl text-xs font-bold cursor-pointer hover:bg-muted transition-colors bg-white shadow-sm border-muted">
                                <i class="fas fa-paperclip text-primary"></i>
                                <span>Lampiran</span>
                                <input type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" class="hidden" onchange="document.getElementById('rektorat-file-name').textContent = Array.from(this.files).map(f => f.name).join(', ');">
                            </label>
                            <span id="rektorat-file-name" class="text-[10px] text-muted-foreground italic truncate max-w-[150px]">No file</span>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 text-white h-12 px-10 text-sm font-black shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Respon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Delete Action -->
        <div class="rounded-xl border bg-card shadow-sm p-6">
            <h4 class="text-xs font-black text-muted-foreground uppercase tracking-widest mb-4">Aksi</h4>
            <form method="POST" action="<?= base_url('rektorat/pengaduan/' . $pengaduan['id'] . '/' . $type . '/delete') ?>">
                <?= csrf_field() ?>
                <button type="button" onclick="confirm('Yakin hapus pengaduan ini?') && this.form.submit()" class="w-full inline-flex items-center justify-center rounded-xl bg-red-600 text-white h-11 text-sm font-bold hover:bg-red-700 transition-all">
                    <i class="fas fa-trash mr-2"></i>Hapus Pengaduan
                </button>
            </form>
        </div>

        <!-- History -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/10 font-bold text-sm italic">Audit Trail Log</div>
            <div class="p-6 relative">
                <div class="absolute left-[31px] top-6 bottom-6 w-0.5 bg-muted"></div>
                <div class="space-y-6 relative">
                    <?php if (!empty($history)): ?>
                        <?php foreach ($history as $h): ?>
                        <div class="flex items-start gap-4">
                            <div class="w-4 h-4 rounded-full border-2 border-primary bg-white z-10 flex items-center justify-center shadow-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] font-black text-foreground block tracking-tight"><?= strtoupper($h['status_to']) ?></span>
                                <span class="text-[8px] text-muted-foreground block font-mono"><?= date('d.m.Y H:i', strtotime($h['created_at'])) ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-[10px] text-muted-foreground italic text-center">Belum ada aktivitas tercatat.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20">
                <h4 class="text-xs font-black text-muted-foreground uppercase tracking-widest flex items-center gap-2">
                    <i class="fas fa-id-card-alt text-primary"></i>
                    Identitas Pengadu
                </h4>
            </div>
            <div class="p-5 space-y-5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary border border-primary/20 shadow-inner">
                        <i class="fas fa-user text-xl"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-black text-foreground truncate"><?= esc($pengaduan['nama_lengkap'] ?? $pengaduan['nama_pengirim']) ?></p>
                        <p class="text-xs font-medium text-muted-foreground"><?= isset($pengaduan['nim']) ? esc($pengaduan['nim']) : esc($pengaduan['email']) ?></p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 gap-4 pt-2">
                    <?php if ($type === 'mahasiswa' && isset($pengaduan['target_lembaga_nama'])): ?>
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Lembaga Teradu</label>
                        <p class="text-[11px] font-black text-primary"><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($pengaduan['prodi'])): ?>
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Program Studi</label>
                        <p class="text-[11px] font-black text-foreground"><?= esc($pengaduan['prodi'] ?? '-') ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($pengaduan['no_telp'])): ?>
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">No. Telepon</label>
                        <p class="text-[11px] font-black text-foreground"><?= esc($pengaduan['no_telp'] ?? '-') ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>