<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Daftar Pengaduan', 'rolePrefix' => 'rektorat']) ?>

<?= $this->section('main') ?>
<?php $currentStatus = $currentStatus ?? ''; ?>
<?php $type = $type ?? 'mahasiswa'; ?>

<!-- Type Toggle (Tabs) -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="<?= base_url('rektorat/pengaduan?type=mahasiswa') ?>" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $type === 'mahasiswa' ? 'bg-primary text-primary-foreground' : 'bg-card border hover:bg-accent' ?>">
        <i class="fas fa-user-graduate mr-2"></i>Mahasiswa
    </a>
    <a href="<?= base_url('rektorat/pengaduan?type=umum') ?>" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $type === 'umum' ? 'bg-primary text-primary-foreground' : 'bg-card border hover:bg-accent' ?>">
        <i class="fas fa-users mr-2"></i>Umum
    </a>
</div>

<!-- Status Filters (Pills) -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="<?= base_url('rektorat/pengaduan?type=' . esc($type, 'url')) ?>" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= empty($currentStatus) ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Semua</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=dikirim" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'dikirim' ? 'bg-yellow-500 text-white' : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' ?>">Dikirim</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=diproses" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'diproses' ? 'bg-blue-500 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200' ?>">Diproses</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=selesai" 
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'selesai' ? 'bg-green-500 text-white' : 'bg-green-100 text-green-800 hover:bg-green-200' ?>">Selesai</a>
</div>

<!-- Table Container -->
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
            <thead class="border-b bg-muted/50">
                <tr>
                    <th class="text-left py-3 px-4 font-medium"><?= $type === 'mahasiswa' ? 'Mahasiswa' : 'Pengirim' ?></th>
                    <th class="text-left py-3 px-4 font-medium">Isi Pengaduan</th>
                    <th class="text-left py-3 px-4 font-medium hidden md:table-cell">Tujuan</th>
                    <th class="text-left py-3 px-4 font-medium hidden lg:table-cell">Tanggal</th>
                    <th class="text-center py-3 px-4 font-medium">Status</th>
                    <th class="text-center py-3 px-4 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y" id="tableBody">
                <?php if (empty($pengaduans)): ?>
                <tr>
                    <td colspan="6" class="py-12 text-center text-muted-foreground">
                        <i class="fas fa-inbox text-4xl mb-3 block opacity-50"></i>
                        Tidak ada pengaduan ditemukan.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($pengaduans as $p): ?>
                <tr class="hover:bg-muted/30 data-row">
                    <td class="py-3 px-4">
                        <div class="font-medium"><?= $type === 'mahasiswa' ? esc($p['nama_lengkap']) : esc($p['nama_pengirim']) ?></div>
                        <div class="text-xs text-muted-foreground"><?= $type === 'mahasiswa' ? esc($p['nim']) : esc($p['email']) ?></div>
                    </td>
                    <td class="py-3 px-4 max-w-xs truncate italic text-muted-foreground">"<?= esc(strip_tags(html_entity_decode($p['isi_pengaduan']))) ?>"</td>
                    <td class="py-3 px-4 hidden md:table-cell"><?= esc($p['target_lembaga_nama'] ?? '-') ?></td>
                    <td class="py-3 px-4 hidden lg:table-cell text-muted-foreground"><?= date('d M Y H:i', strtotime($p['tanggal_pengaduan'])) ?></td>
                    <td class="py-3 px-4 text-center">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                            <?= ucfirst($p['status']) ?>
                        </span>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <a href="<?= base_url('rektorat/pengaduan/' . $p['id'] . '/' . esc($type, 'url')) ?>" class="inline-flex items-center justify-center rounded-lg bg-primary/10 text-primary h-8 px-3 text-xs font-bold hover:bg-primary/20 transition-colors">
                            <i class="fas fa-eye mr-1.5"></i>Detail
                        </a>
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