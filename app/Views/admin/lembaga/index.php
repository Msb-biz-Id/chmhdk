<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Kelola Lembaga', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold tracking-tight">Lembaga</h2>
            <p class="text-sm text-muted-foreground">Kelola akun lembaga penerima pengaduan.</p>
        </div>
        <button type="button" onclick="openDialog('dialog-lembaga')" class="btn btn-primary">
            <i class="fas fa-plus text-xs"></i>Tambah Lembaga
        </button>
    </div>

    <div class="card">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b p-4">
            <div class="flex items-center gap-2 text-sm text-muted-foreground">
                <span>Tampilkan</span>
                <select id="perPage" class="h-8 rounded-md border border-input bg-background px-2 text-sm" onchange="updateTable()">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>data</span>
            </div>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-muted-foreground"></i>
                <input type="text" id="searchInput" placeholder="Cari lembaga..." class="input h-8 w-56 pl-8" oninput="filterTable()">
            </div>
        </div>

        <div class="table-wrap">
            <table class="tbl" id="dataTable">
                <thead class="bg-muted/40">
                    <tr>
                        <th>Nama Lembaga</th>
                        <th>Username</th>
                        <th class="hidden md:table-cell">Email</th>
                        <th class="w-24 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if (empty($lembaga)): ?>
                    <tr>
                        <td colspan="4" class="py-12 text-center text-muted-foreground">
                            <i class="fas fa-building mb-3 block text-3xl opacity-40"></i>
                            Belum ada lembaga terdaftar.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($lembaga as $l): ?>
                    <tr class="data-row">
                        <td class="font-medium"><?= esc($l['nama_lembaga']) ?></td>
                        <td class="text-muted-foreground"><?= esc($l['username']) ?></td>
                        <td class="hidden text-muted-foreground md:table-cell"><?= esc($l['email'] ?? '-') ?></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <button type="button" class="btn btn-ghost btn-icon" title="Edit"
                                    data-edit-action="<?= base_url('admin/lembaga/' . $l['id']) ?>"
                                    data-edit-nama_lembaga="<?= esc($l['nama_lembaga'], 'attr') ?>"
                                    data-edit-email="<?= esc($l['email'] ?? '', 'attr') ?>"
                                    data-edit-username="<?= esc($l['username'], 'attr') ?>"
                                    onclick="openEditLembaga(this)">
                                    <i class="fas fa-pen text-xs"></i>
                                </button>
                                <form method="POST" action="<?= base_url('admin/lembaga/' . $l['id'] . '/delete') ?>" id="del-lembaga-<?= $l['id'] ?>">
                                    <?= csrf_field() ?>
                                    <button type="button" class="btn btn-ghost btn-icon text-destructive hover:bg-red-50 hover:text-red-600" title="Hapus" onclick="confirmDelete('Hapus Lembaga?', 'Lembaga <?= esc($l['nama_lembaga'], 'js') ?> akan dihapus permanen.', 'del-lembaga-<?= $l['id'] ?>')">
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
            <div class="text-sm text-muted-foreground" id="tableInfo">Menampilkan <?= count($lembaga) ?> dari <?= count($lembaga) ?> data</div>
            <div class="flex items-center gap-1" id="pagination"></div>
        </div>
    </div>
</div>

<!-- Dialog Tambah -->
<dialog id="dialog-lembaga" class="modal">
    <div class="modal-backdrop fixed inset-0"></div>
    <div class="relative z-10 w-[calc(100vw-2rem)] max-w-md rounded-xl border bg-background p-0 shadow-xl">
        <div class="flex items-start justify-between border-b p-5">
            <div>
                <h3 class="text-base font-semibold">Tambah Lembaga</h3>
                <p class="mt-1 text-sm text-muted-foreground">Buat akun lembaga baru.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-icon" onclick="closeDialog('dialog-lembaga')"><i class="fas fa-times text-xs"></i></button>
        </div>
        <form method="POST" action="<?= base_url('admin/lembaga') ?>" class="space-y-4 p-5">
            <?= csrf_field() ?>
            <div class="space-y-1.5">
                <label class="label">Nama Lembaga <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lembaga" required class="input" placeholder="Contoh: BAAK">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="label">Username <span class="text-destructive">*</span></label>
                    <input type="text" name="username" required class="input" placeholder="baak">
                </div>
                <div class="space-y-1.5">
                    <label class="label">Email <span class="text-destructive">*</span></label>
                    <input type="email" name="email" required class="input" placeholder="baak@itbtuban.ac.id">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="label">Password <span class="text-destructive">*</span></label>
                <input type="password" name="password" required minlength="6" class="input" placeholder="Minimal 6 karakter">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-outline" onclick="closeDialog('dialog-lembaga')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check text-xs"></i>Simpan</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Dialog Edit -->
<dialog id="dialog-lembaga-edit" class="modal">
    <div class="modal-backdrop fixed inset-0"></div>
    <div class="relative z-10 w-[calc(100vw-2rem)] max-w-md rounded-xl border bg-background p-0 shadow-xl">
        <div class="flex items-start justify-between border-b p-5">
            <div>
                <h3 class="text-base font-semibold">Edit Lembaga</h3>
                <p class="mt-1 text-sm text-muted-foreground">Perbarui data lembaga.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-icon" onclick="closeDialog('dialog-lembaga-edit')"><i class="fas fa-times text-xs"></i></button>
        </div>
        <form method="POST" action="" id="form-lembaga-edit" class="space-y-4 p-5">
            <?= csrf_field() ?>
            <div class="space-y-1.5">
                <label class="label">Nama Lembaga <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lembaga" id="edit-lembaga-nama" required class="input">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1.5">
                    <label class="label">Username <span class="text-destructive">*</span></label>
                    <input type="text" name="username" id="edit-lembaga-username" required class="input">
                </div>
                <div class="space-y-1.5">
                    <label class="label">Email <span class="text-destructive">*</span></label>
                    <input type="email" name="email" id="edit-lembaga-email" required class="input">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="label">Password Baru</label>
                <input type="password" name="password" minlength="6" class="input" placeholder="Kosongkan jika tidak mengubah">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-outline" onclick="closeDialog('dialog-lembaga-edit')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check text-xs"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</dialog>

<script>
function openEditLembaga(btn) {
    document.getElementById('form-lembaga-edit').action = btn.dataset.editAction;
    document.getElementById('edit-lembaga-nama').value = btn.dataset.editNama_lembaga || '';
    document.getElementById('edit-lembaga-username').value = btn.dataset.editUsername || '';
    document.getElementById('edit-lembaga-email').value = btn.dataset.editEmail || '';
    openDialog('dialog-lembaga-edit');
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
