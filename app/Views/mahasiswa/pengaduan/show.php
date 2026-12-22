<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Detail Pengaduan', 'rolePrefix' => 'mahasiswa']) ?>

<?= $this->section('main') ?>
<div class="flex items-center justify-between mb-4">
    <a href="<?= base_url('mahasiswa/pengaduan') ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>
    <a href="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id'] . '/export-pdf') ?>" target="_blank" class="inline-flex items-center justify-center rounded-full bg-primary text-primary-foreground h-7 px-3 text-[10px] font-bold hover:bg-primary/90 transition-colors">
        <i class="fas fa-file-pdf mr-1"></i>PDF A4
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Pengaduan Detail -->
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="p-6 border-b flex items-center justify-between">
                <h3 class="text-lg font-semibold text-foreground">Detail Pengaduan</h3>
                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $pengaduan['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($pengaduan['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                    <?= strtoupper($pengaduan['status']) ?>
                </span>
            </div>
            <div class="p-6">
                <div class="prose max-w-none text-foreground leading-relaxed">
                    <?= $pengaduan['isi_pengaduan'] ?>
                </div>
                
                <?php if (!empty($pengaduan['lampiran'])): ?>
                <div class="mt-6 p-4 bg-muted/50 rounded-lg border border-dashed">
                    <p class="text-xs font-bold text-muted-foreground mb-3 uppercase tracking-widest"><i class="fas fa-paperclip mr-2 text-primary"></i>Lampiran Pengaduan:</p>
                    <a href="<?= base_url('uploads/' . $pengaduan['lampiran']) ?>" target="_blank" class="inline-flex items-center px-4 py-2 bg-card border rounded-lg text-primary hover:underline text-sm font-medium shadow-sm group transition-all">
                        <i class="fas fa-file-download mr-2 group-hover:scale-110 transition-transform"></i>
                        <?= esc($pengaduan['lampiran']) ?>
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($pengaduan['status'] === 'dikirim'): ?>
                <div class="mt-6 pt-6 border-t flex gap-3">
                    <a href="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id'] . '/edit') ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent transition-colors">
                        <i class="fas fa-edit mr-2 text-primary"></i>Perbaiki Pengaduan
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tanggapan & Percakapan -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20 flex items-center justify-between">
                <h3 class="text-sm font-bold">Percakapan (<?= count($tanggapans) ?>)</h3>
            </div>
            <div class="p-6">
                <?php if (empty($tanggapans)): ?>
                <div class="text-center py-10">
                    <i class="fas fa-comments text-4xl text-muted-foreground/30 mb-3"></i>
                    <p class="text-muted-foreground text-sm italic">Belum ada tanggapan. Petugas akan segera memproses pengaduan Anda.</p>
                </div>
                <?php else: ?>
                <div class="space-y-8">
                    <?php foreach ($tanggapans as $t): ?>
                    <div class="flex gap-4 <?= $t['oleh_role'] === 'mahasiswa' ? 'flex-row-reverse' : '' ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm <?= $t['oleh_role'] === 'mahasiswa' ? 'bg-primary text-white' : ($t['oleh_role'] === 'admin' ? 'bg-purple-600 text-white' : 'bg-blue-600 text-white') ?>">
                            <i class="fas <?= $t['oleh_role'] === 'mahasiswa' ? 'fa-user' : ($t['oleh_role'] === 'admin' ? 'fa-user-shield' : 'fa-building') ?> text-[10px]"></i>
                        </div>
                        <div class="flex-1 <?= $t['oleh_role'] === 'mahasiswa' ? 'text-right' : '' ?>">
                            <div class="flex items-center gap-2 mb-2 <?= $t['oleh_role'] === 'mahasiswa' ? 'justify-end' : '' ?>">
                                <span class="text-xs font-bold text-foreground"><?= $t['oleh_role'] === 'mahasiswa' ? 'Anda' : ($t['oleh_role'] === 'admin' ? 'Administrator' : esc($t['nama_lembaga'] ?? 'Petugas')) ?></span>
                                <span class="text-[10px] text-muted-foreground"><?= date('d M Y, H:i', strtotime($t['created_at'])) ?></span>
                            </div>
                            <div class="p-4 rounded-2xl text-sm inline-block shadow-sm text-left max-w-full <?= $t['oleh_role'] === 'mahasiswa' ? 'bg-primary text-white rounded-tr-none' : 'bg-muted text-foreground rounded-tl-none border-l-4 border-blue-400' ?>">
                                <div class="prose prose-sm prose-invert max-w-none">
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
                
                <!-- Reply Form -->
                <?php if ($pengaduan['status'] !== 'selesai'): ?>
                <form method="POST" action="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id'] . '/tanggapan') ?>" enctype="multipart/form-data" class="mt-8 pt-8 border-t space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <label class="text-xs font-bold text-muted-foreground mb-2 block uppercase tracking-widest">Kirim Balasan</label>
                        <textarea name="tanggapan" rows="4" class="flex w-full rounded-xl border border-input bg-background px-4 py-3 text-sm focus:ring-2 focus:ring-primary shadow-sm transition-all ckeditor-active" placeholder="Balas tanggapan petugas..."></textarea>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <label class="flex items-center gap-2 px-3 py-2 border rounded-lg text-xs font-bold cursor-pointer hover:bg-muted transition-colors bg-white shadow-sm group">
                                <i class="fas fa-paperclip text-primary group-hover:rotate-45 transition-transform"></i>
                                <span class="group-hover:text-primary">Lampiran Baru</span>
                                <input type="file" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx" class="hidden" onchange="document.getElementById('mhs-resp-file').textContent = Array.from(this.files).map(f => f.name).join(', '); document.getElementById('mhs-resp-file').className = 'text-[10px] text-primary font-bold';">
                            </label>
                            <span id="mhs-resp-file" class="text-[10px] text-muted-foreground italic truncate max-w-[150px]">Opsional</span>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-primary text-primary-foreground h-11 px-8 text-sm font-bold shadow-lg hover:shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Balasan
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <div class="mt-8 p-6 rounded-2xl bg-green-50 border border-green-100 text-center shadow-sm">
                    <p class="text-sm font-bold text-green-700 flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle text-xl"></i>
                        Pengaduan ini telah selesai diproses.
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="space-y-6">
        <!-- History Timeline -->
        <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
            <div class="p-4 border-b bg-muted/20">
                <h3 class="font-bold text-sm">Status Timeline</h3>
            </div>
            <div class="p-6 relative">
                <div class="absolute left-[31px] top-6 bottom-6 w-0.5 bg-muted"></div>
                <div class="space-y-6 relative">
                    <?php if (!empty($history)): ?>
                        <?php foreach ($history as $h): ?>
                        <div class="flex items-start gap-4">
                            <div class="w-4 h-4 rounded-full border-2 border-primary bg-white z-10 flex items-center justify-center">
                                <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                            </div>
                            <div>
                                <div class="flex flex-col">
                                    <span class="text-[11px] font-black text-foreground"><?= strtoupper($h['status_to']) ?></span>
                                    <span class="text-[9px] font-medium text-muted-foreground"><?= date('d M Y, H:i', strtotime($h['created_at'])) ?></span>
                                </div>
                                <p class="text-[11px] mt-1 text-muted-foreground leading-tight"><?= esc($h['keterangan']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="flex items-start gap-4">
                            <div class="w-4 h-4 rounded-full border-2 border-yellow-500 bg-white z-10 flex items-center justify-center">
                                <div class="w-1.5 h-1.5 rounded-full bg-yellow-500"></div>
                            </div>
                            <div>
                                <span class="text-[11px] font-black text-yellow-600 uppercase">DIKIRIM</span>
                                <p class="text-[9px] font-medium text-muted-foreground"><?= date('d M Y, H:i', strtotime($pengaduan['tanggal_pengaduan'])) ?></p>
                                <p class="text-[11px] mt-1 text-muted-foreground leading-tight">Pengaduan Anda telah diterima sistem.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Detail Info -->
        <div class="rounded-xl border bg-card shadow-sm">
            <div class="p-4 border-b bg-muted/10">
                <h3 class="font-bold text-sm">Informasi Dasar</h3>
            </div>
            <div class="p-6 space-y-5">
                <div>
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Tanggal Kirim</label>
                    <p class="text-sm font-semibold text-foreground"><?= date('d M Y', strtotime($pengaduan['tanggal_pengaduan'])) ?></p>
                    <p class="text-[10px] text-muted-foreground"><?= date('H:i', strtotime($pengaduan['tanggal_pengaduan'])) ?> WIB</p>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Lembaga Terkait</label>
                    <p class="text-sm font-bold text-primary"><?= esc($pengaduan['target_lembaga_nama'] ?? 'Tidak ditentukan') ?></p>
                </div>
                <div class="pt-4 border-t">
                    <label class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block mb-1">Kategori Pengaduan</label>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-100 text-blue-800 border border-blue-200">MAHASISWA</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
