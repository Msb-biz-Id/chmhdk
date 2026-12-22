<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Detail Pengaduan Umum', 'rolePrefix' => 'lembaga']) ?>

<?= $this->section('main') ?>
<div class="flex items-center justify-between mb-6">
    <a href="<?= base_url('lembaga/pengaduan?type=umum') ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('lembaga/pengaduan/umum/' . $pengaduan['id'] . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('lembaga/pengaduan/umum/' . $pengaduan['id'] . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors"><i class="fas fa-file-pdf mr-1"></i>PDF A4</a>
    <span class="px-3 py-1 rounded-full text-xs font-black <?= $pengaduan['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($pengaduan['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
        <?= strtoupper($pengaduan['status']) ?>
    </span>    </div>    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="p-6 border-b flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold">
                        <?= strtoupper(substr($pengaduan['nama_pengirim'], 0, 1)) ?>
                    </div>
                    <div>
                        <h3 class="font-bold text-foreground"><?= esc($pengaduan['nama_pengirim']) ?></h3>
                        <p class="text-[10px] text-muted-foreground"><?= esc($pengaduan['email']) ?> &bull; <?= esc($pengaduan['no_telp'] ?? '-') ?></p>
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
                    <?php $isPengadu = $t['oleh_role'] === 'umum'; ?>
                    <div class="flex gap-4 <?= $isPengadu ? '' : 'flex-row-reverse' ?>">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm <?= $isPengadu ? 'bg-primary text-white' : 'bg-blue-600 text-white' ?>">
                            <i class="fas <?= $isPengadu ? 'fa-user' : 'fa-building' ?> text-xs"></i>
                        </div>
                        <div class="flex-1 <?= $isPengadu ? '' : 'text-right' ?>">
                            <div class="flex items-center gap-2 mb-1.5 <?= $isPengadu ? '' : 'justify-end' ?>">
                                <span class="text-xs font-black text-foreground uppercase tracking-tight">
                                    <?php
                                    if ($isPengadu) {
                                        echo esc($pengaduan['nama_pengirim']);
                                    } elseif ($t['oleh_role'] === 'lembaga') {
                                        echo esc($t['nama_lembaga'] ?? 'Lembaga');
                                    } elseif ($t['oleh_role'] === 'rektorat') {
                                        echo 'Rektorat';
                                    } else {
                                        echo 'Admin';
                                    }
                                    ?>
                                </span>
                                <span class="text-[10px] text-muted-foreground"><?= date('H:i, d M', strtotime($t['created_at'])) ?></span>
                            </div>
                            <div class="p-4 rounded-2xl text-sm inline-block shadow-sm text-left max-w-full <?= $isPengadu ? 'bg-muted text-foreground rounded-tl-none border-l-4 border-primary' : 'bg-blue-600 text-white rounded-tr-none' ?>">
                                <div class="prose prose-sm <?= $isPengadu ? '' : 'prose-invert' ?> max-w-none">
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

                <form method="POST" action="<?= base_url('lembaga/pengaduan/umum/' . $pengaduan['id'] . '/tanggapan') ?>" enctype="multipart/form-data" class="mt-10 pt-8 border-t space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="text-xs font-black text-muted-foreground mb-3 block uppercase tracking-[0.2em] px-1">Tanggapan Lembaga</label>
                        <textarea name="tanggapan" rows="4" class="flex w-full rounded-2xl border border-input bg-background px-4 py-4 text-sm focus:ring-4 focus:ring-primary/10 shadow-sm transition-all ckeditor-active" placeholder="Berikan penjelasan atau respon terhadap pengaduan..."></textarea>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-2">
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 px-4 py-2 border rounded-xl text-xs font-black cursor-pointer hover:bg-muted transition-all bg-white shadow-sm border-blue-100 group">
                                <i class="fas fa-paperclip text-blue-500 group-hover:rotate-12 transition-transform"></i>
                                <span class="text-blue-600">Lampirkan File</span>
                                <input type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" class="hidden" onchange="document.getElementById('file-chosen').textContent = Array.from(this.files).map(f => f.name).join(', '); document.getElementById('file-chosen').className = 'text-xs text-blue-600 font-bold';">
                            </label>
                            <span id="file-chosen" class="text-[10px] text-muted-foreground italic truncate max-w-[200px]">Opsional (Gambar/PDF)</span>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 text-white h-12 px-10 text-sm font-black shadow-xl shadow-blue-500/20 hover:shadow-blue-500/40 hover:-translate-y-0.5 active:translate-y-0 transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Respon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl border bg-card shadow-sm p-6 bg-gradient-to-br from-white to-muted/20">
            <h4 class="text-xs font-black text-muted-foreground uppercase tracking-widest mb-4">Pengaturan Status</h4>
            <form method="POST" action="<?= base_url('lembaga/pengaduan/umum/' . $pengaduan['id'] . '/status') ?>" class="space-y-4">
                <?= csrf_field() ?>
                <select name="status" class="flex h-11 w-full rounded-xl border border-input bg-background px-4 py-2 text-sm font-bold focus:ring-4 focus:ring-primary/10">
                    <option value="dikirim" <?= $pengaduan['status'] === 'dikirim' ? 'selected' : '' ?>>DIKIRIM (PENDING)</option>
                    <option value="diproses" <?= $pengaduan['status'] === 'diproses' ? 'selected' : '' ?>>DALAM PROSES</option>
                    <option value="selesai" <?= $pengaduan['status'] === 'selesai' ? 'selected' : '' ?>>SELESAI (CLOSED)</option>
                </select>
                <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-foreground text-background h-11 text-sm font-bold hover:shadow-lg transition-all">
                    Simpan Perubahan
                </button>
            </form>
        </div>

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
                                <p class="text-[10px] mt-1 text-muted-foreground bg-muted/30 p-2 rounded-lg border border-dashed truncate hover:whitespace-normal transition-all" title="<?= esc($h['keterangan']) ?>"><?= esc($h['keterangan']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-[10px] text-muted-foreground italic text-center">Belum ada aktivitas tercatat.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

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
                        <p class="text-sm font-black text-foreground truncate"><?= esc($pengaduan['nama_pengirim']) ?></p>
                        <p class="text-xs font-medium text-muted-foreground">Masyarakat Umum</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 pt-2">
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Email</label>
                        <p class="text-[11px] font-black text-primary break-all"><?= esc($pengaduan['email']) ?></p>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Nomor Telepon</label>
                        <p class="text-[11px] font-black text-foreground"><?= esc($pengaduan['no_telp'] ?? '-') ?></p>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Lembaga Tujuan</label>
                        <p class="text-[11px] font-black text-foreground"><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
