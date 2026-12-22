<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Kelola Mahasiswa', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<?php $prodiList = $prodiList ?? \App\Models\MahasiswaModel::getProdiList(); ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight">Mahasiswa</h2>
            <p class="text-sm text-muted-foreground">Kelola akun mahasiswa yang terdaftar.</p>
        </div>
        <button type="button" onclick="openDialog('dialog-mahasiswa')" class="btn btn-primary">
            <i class="fas fa-plus text-xs"></i>Tambah Mahasiswa
        </button>
    </div>

    <div class="card">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b p-4">
            <div class="flex items-center gap-2 text-sm text-muted-foreground">
                <span>Tampilkan</span>
                <select id="perPage" class="h-8 rounded-md border border-input bg-background px-2 text-sm" onchange="updateTable()">
                    <option value="10" selected>10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option>
                </select>
                <span>data</span>
            </div>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-muted-foreground"></i>
                <input type="text" id="searchInput" placeholder="Cari mahasiswa..." class="input h-8 w-56 pl-8" oninput="filterTable()">
            </div>
        </div>

        <div class="table-wrap">
            <table class="tbl">
                <thead class="bg-muted/40">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th class="hidden md:table-cell">Prodi</th>
                        <th class="hidden lg:table-cell">Email</th>
                        <th class="w-24 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (empty($mahasiswa)): ?>
                    <tr><td colspan="5" class="py-12 text-center text-muted-foreground"><i class="fas fa-users mb-3 block text-3xl opacity-40"></i>Belum ada mahasiswa terdaftar.</td></tr>
                    <?php else: ?>
                    <?php foreach ($mahasiswa as $m): ?>
                    <tr class="data-row">
                        <td class="font-medium"><?= esc($m['nim']) ?></td>
                        <td><?= esc($m['nama_lengkap']) ?></td>
                        <td class="hidden text-muted-foreground md:table-cell"><?= esc($m['prodi']) ?></td>
                        <td class="hidden text-muted-foreground lg:table-cell"><?= esc($m['email'] ?? '-') ?></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" class="btn btn-ghost btn-icon" title="Edit"
                                    data-edit-action="<?= base_url('admin/mahasiswa/' . $m['id']) ?>"
                                    data-edit-nim="<?= esc($m['nim'], 'attr') ?>"
                                    data-edit-nama="<?= esc($m['nama_lengkap'], 'attr') ?>"
                                    data-edit-prodi="<?= esc($m['prodi'], 'attr') ?>"
                                    data-edit-email="<?= esc($m['email'] ?? '', 'attr') ?>"
                                    onclick="openEditMahasiswa(this)">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                <form method="POST" action="<?= base_url('admin/mahasiswa/' . $m['id'] . '/delete') ?>" id="del-mhs-<?= $m['id'] ?>">
                                    <?= csrf_field() ?>
                                    <button type="button" class="btn btn-ghost btn-icon text-destructive hover:bg-red-50 hover:text-red-600" title="Hapus" onclick="confirmDelete('Hapus Mahasiswa?', 'Mahasiswa <?= esc($m['nama_lengkap'], 'js') ?> dan semua pengaduan terkait akan dihapus permanen.', 'del-mhs-<?= $m['id'] ?>')">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t p-4">
            <div class="text-sm text-muted-foreground" id="tableInfo">Menampilkan <?= count($mahasiswa) ?> dari <?= count($mahasiswa) ?> data</div>
            <div class="flex items-center gap-1" id="pagination"></div>
        </div>
    </div>
</div>

<!-- Dialog Tambah -->
<dialog id="dialog-mahasiswa" class="modal">
    <div class="modal-backdrop fixed inset-0"></div>
    <div class="relative z-10 max-h-[90vh] w-[calc(100vw-2rem)] max-w-md overflow-y-auto rounded-xl border bg-background p-0 shadow-xl">
        <div class="flex items-start justify-between border-b p-5">
            <div>
                <h3 class="text-base font-semibold">Tambah Mahasiswa</h3>
                <p class="mt-1 text-sm text-muted-foreground">Buat akun mahasiswa baru.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-icon" onclick="closeDialog('dialog-mahasiswa')"><i class="fas fa-times text-xs"></i></button>
        </div>
        <form method="POST" action="<?= base_url('admin/mahasiswa') ?>" class="space-y-4 p-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="label">NIM <span class="text-destructive">*</span></label>
                    <input type="text" name="nim" required class="input" placeholder="20240001">
                </div>
                <div class="space-y-1.5">
                    <label class="label">Program Studi <span class="text-destructive">*</span></label>
                    <select name="prodi" required class="input">
                        <?php foreach ($prodiList as $p): ?><option value="<?= esc($p) ?>"><?= esc($p) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="label">Nama Lengkap <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lengkap" required class="input" placeholder="Nama lengkap">
            </div>
            <div class="space-y-1.5">
                <label class="label">Email <span class="text-muted-foreground font-normal">(opsional)</span></label>
                <input type="email" name="email" class="input" placeholder="nama@itbtuban.ac.id">
            </div>
            <div class="space-y-1.5">
                <label class="label">Password <span class="text-destructive">*</span></label>
                <input type="password" name="password" required minlength="6" class="input" placeholder="Minimal 6 karakter">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-outline" onclick="closeDialog('dialog-mahasiswa')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check text-xs"></i>Simpan</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Dialog Edit -->
<dialog id="dialog-mahasiswa-edit" class="modal">
    <div class="modal-backdrop fixed inset-0"></div>
    <div class="relative z-10 max-h-[90vh] w-[calc(100vw-2rem)] max-w-md overflow-y-auto rounded-xl border bg-background p-0 shadow-xl">
        <div class="flex items-start justify-between border-b p-5">
            <div>
                <h3 class="text-base font-semibold">Edit Mahasiswa</h3>
                <p class="mt-1 text-sm text-muted-foreground">Perbarui data mahasiswa.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-icon" onclick="closeDialog('dialog-mahasiswa-edit')"><i class="fas fa-times text-xs"></i></button>
        </div>
        <form method="POST" action="" id="form-mahasiswa-edit" class="space-y-4 p-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="label">NIM <span class="text-destructive">*</span></label>
                    <input type="text" name="nim" id="edit-mhs-nim" required class="input">
                </div>
                <div class="space-y-1.5">
                    <label class="label">Program Studi <span class="text-destructive">*</span></label>
                    <select name="prodi" id="edit-mhs-prodi" required class="input">
                        <?php foreach ($prodiList as $p): ?><option value="<?= esc($p) ?>"><?= esc($p) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="label">Nama Lengkap <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lengkap" id="edit-mhs-nama" required class="input">
            </div>
            <div class="space-y-1.5">
                <label class="label">Email</label>
                <input type="email" name="email" id="edit-mhs-email" class="input">
            </div>
            <div class="space-y-1.5">
                <label class="label">Password Baru</label>
                <input type="password" name="password" minlength="6" class="input" placeholder="Kosongkan jika tidak mengubah">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-outline" onclick="closeDialog('dialog-mahasiswa-edit')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check text-xs"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</dialog>

<script>
function openEditMahasiswa(btn) {
    document.getElementById('form-mahasiswa-edit').action = btn.dataset.editAction;
    document.getElementById('edit-mhs-nim').value = btn.dataset.editNim || '';
    document.getElementById('edit-mhs-nama').value = btn.dataset.editNama || '';
    document.getElementById('edit-mhs-prodi').value = btn.dataset.editProdi || '';
    document.getElementById('edit-mhs-email').value = btn.dataset.editEmail || '';
    openDialog('dialog-mahasiswa-edit');
}

let currentPage = 1, perPage = 10, filteredRows = [];
function initTable() { filteredRows = Array.from(document.querySelectorAll('#tableBody .data-row')); updateTable(); }
function updateTable() { perPage = parseInt(document.getElementById('perPage').value); filterTable(); }
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    filteredRows = Array.from(document.querySelectorAll('#tableBody .data-row')).filter(r => r.textContent.toLowerCase().includes(search));
    currentPage = 1; renderPage();
}
function renderPage() {
    const total = filteredRows.length, totalPages = Math.ceil(total / perPage), start = (currentPage - 1) * perPage, end = start + perPage;
    document.querySelectorAll('#tableBody .data-row').forEach(r => r.style.display = 'none');
    filteredRows.slice(start, end).forEach(r => r.style.display = '');
    document.getElementById('tableInfo').textContent = `Menampilkan ${Math.min(end, total)} dari ${total} data`;
    let html = `<button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="btn btn-outline btn-icon"><i class="fas fa-chevron-left text-[10px]"></i></button>`;
    for (let i = 1; i <= totalPages; i++) {
        if (totalPages > 5 && !(i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1))) {
            if (i === currentPage - 2 || i === currentPage + 2) html += '<span class="px-1 text-xs text-muted-foreground">...</span>';
            continue;
        }
        html += `<button onclick="goToPage(${i})" class="btn btn-icon ${i === currentPage ? 'btn-primary' : 'btn-outline'}">${i}</button>`;
    }
    html += `<button onclick="goToPage(${currentPage + 1})" ${currentPage >= totalPages ? 'disabled' : ''} class="btn btn-outline btn-icon"><i class="fas fa-chevron-right text-[10px]"></i></button>`;
    document.getElementById('pagination').innerHTML = html;
}
function goToPage(page) {
    const totalPages = Math.ceil(filteredRows.length / perPage);
    if (page >= 1 && page <= totalPages) { currentPage = page; renderPage(); }
}
document.addEventListener('DOMContentLoaded', initTable);
</script>
<?= $this->endSection() ?>
