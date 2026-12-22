<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Pengaduan Umum', 'rolePrefix' => 'admin']) ?>


<?= $this->section('main') ?>
<!-- Filter -->
<div class="mb-6 flex flex-wrap gap-2">
    <a href="<?= base_url('admin/pengaduan-umum') ?>" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium <?= !$currentStatus ? 'bg-primary text-primary-foreground' : 'bg-card border hover:bg-accent' ?>">
        Semua
    </a>
    <a href="<?= base_url('admin/pengaduan-umum?status=dikirim') ?>" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium <?= $currentStatus === 'dikirim' ? 'bg-yellow-500 text-white' : 'bg-card border hover:bg-accent' ?>">
        Dikirim
    </a>
    <a href="<?= base_url('admin/pengaduan-umum?status=diproses') ?>" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium <?= $currentStatus === 'diproses' ? 'bg-blue-500 text-white' : 'bg-card border hover:bg-accent' ?>">
        Diproses
    </a>
    <a href="<?= base_url('admin/pengaduan-umum?status=selesai') ?>" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium <?= $currentStatus === 'selesai' ? 'bg-green-500 text-white' : 'bg-card border hover:bg-accent' ?>">
        Selesai
    </a>
</div>

<!-- Table -->
<div class="rounded-xl border bg-card shadow-sm overflow-hidden">
    <!-- Search -->
    <div class="p-4 border-b flex flex-wrap gap-3 items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="text-sm text-muted-foreground">Tampilkan</span>
            <select id="perPage" class="h-9 rounded-md border border-input bg-background px-2 text-sm" onchange="updateTable()">
                <option value="10" selected>10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span class="text-sm text-muted-foreground">data</span>
        </div>
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground text-sm"></i>
            <input type="text" id="searchInput" placeholder="Cari pengaduan..." 
                   class="pl-9 h-9 rounded-md border border-input bg-background px-3 text-sm w-64"
                   oninput="filterTable()">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-muted/50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium">Nama</th>
                    <th class="px-4 py-3 text-left font-medium">Email / No HP</th>
                    <th class="px-4 py-3 text-left font-medium hidden md:table-cell">Lembaga Tujuan</th>
                    <th class="px-4 py-3 text-left font-medium">Isi Pengaduan</th>
                    <th class="px-4 py-3 text-left font-medium">Tanggal</th>
                    <th class="px-4 py-3 text-left font-medium">Status</th>
                    <th class="px-4 py-3 text-center font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y" id="tableBody">
                <?php if (empty($pengaduans)): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">
                            Tidak ada data pengaduan umum.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pengaduans as $p): ?>
                    <tr class="hover:bg-muted/30 data-row">
                        <td class="px-4 py-3 font-medium"><?= esc($p['nama_pengirim']) ?></td>
                        <td class="px-4 py-3">
                            <div class="text-xs"><?= esc($p['email']) ?></div>
                            <div class="text-xs text-muted-foreground"><?= esc($p['no_telp'] ?? '-') ?></div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell"><?= esc($p['target_lembaga_nama'] ?? '-') ?></td>
                        <td class="px-4 py-3 max-w-xs truncate"><?= esc(substr(strip_tags($p['isi_pengaduan']), 0, 50)) ?>...</td>
                        <td class="px-4 py-3 text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="<?= base_url('admin/pengaduan-umum/' . $p['id']) ?>" class="p-2 rounded-lg bg-primary/10 text-primary hover:bg-primary/20" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form id="delete-form-<?= $p['id'] ?>" action="<?= base_url('admin/pengaduan-umum/' . $p['id'] . '/delete') ?>" method="POST" class="inline">
                                    <?= csrf_field() ?>
                                    <button type="button" onclick="confirmDelete('Hapus Pengaduan?', 'Pengaduan dari <?= esc($p['nama_pengirim']) ?> akan dihapus permanen.', 'delete-form-<?= $p['id'] ?>')" class="p-2 rounded-lg bg-destructive/10 text-destructive hover:bg-destructive/20" title="Hapus">
                                        <i class="fas fa-trash"></i>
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
    
    <!-- Info & Pagination -->
    <div class="p-4 border-t flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-muted-foreground" id="tableInfo">
            Menampilkan <?= count($pengaduans) ?> dari <?= count($pengaduans) ?> data
        </div>
        <div class="flex items-center gap-2" id="pagination"></div>
    </div>
</div>

<script>
let currentPage = 1;
let perPage = 10;
let filteredRows = [];

function initTable() {
    const rows = document.querySelectorAll('#tableBody .data-row');
    filteredRows = Array.from(rows);
    updateTable();
}

function updateTable() {
    perPage = parseInt(document.getElementById('perPage').value);
    filterTable();
}

function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody .data-row');
    
    filteredRows = Array.from(rows).filter(row => {
        const text = row.textContent.toLowerCase();
        return text.includes(search);
    });
    
    currentPage = 1;
    renderPage();
}

function renderPage() {
    const total = filteredRows.length;
    const totalPages = Math.ceil(total / perPage);
    const start = (currentPage - 1) * perPage;
    const end = start + perPage;
    
    document.querySelectorAll('#tableBody .data-row').forEach(row => row.style.display = 'none');
    filteredRows.slice(start, end).forEach(row => row.style.display = '');
    
    document.getElementById('tableInfo').textContent = `Menampilkan ${Math.min(end, total)} dari ${total} data`;
    
    let paginationHtml = '';
    
    paginationHtml += `<button onclick="goToPage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="h-8 w-8 rounded border bg-background text-sm disabled:opacity-50"><i class="fas fa-chevron-left"></i></button>`;
    
    for (let i = 1; i <= totalPages; i++) {
        if (totalPages > 5) {
            if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                paginationHtml += `<button onclick="goToPage(${i})" class="h-8 w-8 rounded border text-sm ${i === currentPage ? 'bg-primary text-white' : 'bg-background'}">${i}</button>`;
            } else if (i === currentPage - 2 || i === currentPage + 2) {
                paginationHtml += '<span class="text-sm">...</span>';
            }
        } else {
            paginationHtml += `<button onclick="goToPage(${i})" class="h-8 w-8 rounded border text-sm ${i === currentPage ? 'bg-primary text-white' : 'bg-background'}">${i}</button>`;
        }
    }
    
    paginationHtml += `<button onclick="goToPage(${currentPage + 1})" ${currentPage >= totalPages ? 'disabled' : ''} class="h-8 w-8 rounded border bg-background text-sm disabled:opacity-50"><i class="fas fa-chevron-right"></i></button>`;
    
    document.getElementById('pagination').innerHTML = paginationHtml;
}

function goToPage(page) {
    const totalPages = Math.ceil(filteredRows.length / perPage);
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        renderPage();
    }
}

document.addEventListener('DOMContentLoaded', initTable);
</script>
<?= $this->endSection() ?>
