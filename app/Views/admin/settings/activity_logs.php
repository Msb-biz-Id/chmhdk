<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Log Aktivitas', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<!-- Filter & Actions -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex flex-wrap gap-2">
        <a href="<?= base_url('admin/settings/activity-logs') ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= empty($currentUserType) ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Semua</a>
        <a href="?user_type=admin" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentUserType === 'admin' ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Admin</a>
        <a href="?user_type=lembaga" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentUserType === 'lembaga' ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Lembaga</a>
        <a href="?user_type=mahasiswa" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentUserType === 'mahasiswa' ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Mahasiswa</a>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?= base_url('admin/settings/activity-logs/export' . (empty($currentUserType) ? '' : '?user_type=' . $currentUserType)) ?>" class="inline-flex items-center justify-center rounded-lg bg-green-600 text-white h-9 px-4 text-xs font-bold hover:bg-green-700 transition-colors shadow-sm">
            <i class="fas fa-file-excel mr-2"></i>Ekspor Excel
        </a>
        <form id="clear-logs-form" action="<?= base_url('admin/settings/activity-logs/clear') ?>" method="POST" class="inline">
            <?= csrf_field() ?>
            <input type="hidden" name="days" value="0">
            <button type="button" onclick="confirmDelete('Bersihkan Log?', 'Seluruh riwayat log yang ditampilkan akan dihapus selamanya!', 'clear-logs-form')" class="inline-flex items-center justify-center rounded-lg bg-destructive/10 text-destructive h-9 px-4 text-xs font-bold hover:bg-destructive/20 transition-colors">
                <i class="fas fa-trash-alt mr-2"></i>Hapus Semua
            </button>
        </form>
    </div>
</div>

<!-- Activity Logs Table -->
<div class="rounded-xl border bg-card shadow-sm overflow-hidden">
    <!-- Search & Filter -->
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
            <input type="text" id="searchInput" placeholder="Cari log..." 
                   class="pl-9 h-9 rounded-md border border-input bg-background px-3 text-sm w-64"
                   oninput="filterTable()">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b bg-muted/50">
                    <th class="px-4 py-3 text-left text-sm font-medium">Waktu</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">User</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Role</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Aksi</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">Aksi</th>
                    <th class="px-4 py-3 text-left text-sm font-medium">IP</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php foreach ($logs as $log): ?>
                <tr class="border-b hover:bg-muted/30 data-row">
                    <td class="px-4 py-3 text-sm"><?= date('d M Y H:i', strtotime($log['created_at'])) ?></td>
                    <td class="px-4 py-3 text-sm"><?= esc($log['user_name'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-sm">
                        <span class="px-2 py-1 rounded-full text-xs font-medium <?= $log['user_type'] === 'admin' ? 'bg-purple-100 text-purple-800' : ($log['user_type'] === 'lembaga' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                            <?= ucfirst($log['user_type'] ?? '-') ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm"><?= esc($log['action'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-sm max-w-xs truncate"><?= esc($log['description'] ?? '-') ?></td>
                    <td class="px-4 py-3 text-sm">
                        <form id="delete-log-<?= $log['id'] ?>" action="<?= base_url('admin/settings/activity-logs/' . $log['id'] . '/delete') ?>" method="POST" class="inline">
                            <?= csrf_field() ?>
                            <button type="button" onclick="confirmDelete('Hapus Record ini?', 'Log aktivitas ini akan dihapus permanen.', 'delete-log-<?= $log['id'] ?>')" class="text-destructive hover:text-destructive/80 transition-colors p-1" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-sm text-muted-foreground"><?= esc($log['ip_address'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data log</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Info & Pagination -->
    <div class="p-4 border-t flex flex-wrap items-center justify-between gap-2">
        <div class="text-sm text-muted-foreground" id="tableInfo">
            Menampilkan <?= count($logs) ?> dari <?= count($logs) ?> data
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
