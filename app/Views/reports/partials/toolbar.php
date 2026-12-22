<?php
/**
 * Shared toolbar for report pages.
 * Required: $action, $exportBase, $filter, $start_date, $end_date
 * Optional: $lembagas, $current_lembaga
 */
$presets = [
    'daily' => 'Hari Ini',
    'weekly' => '7 Hari',
    'monthly' => '30 Hari',
    'all' => 'Semua',
];
$extraQuery = http_build_query(array_filter([
    'filter' => $filter,
    'start_date' => $start_date,
    'end_date' => $end_date,
    'lembaga_id' => $current_lembaga ?? null,
], fn ($v) => $v !== null && $v !== ''));
$exportQuery = $extraQuery ? '?' . $extraQuery : '';
?>
<div class="card mb-6">
    <div class="p-4 sm:p-5 space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold tracking-tight">Laporan Pengaduan</h2>
                <p class="text-sm text-muted-foreground mt-0.5">
                    <?= $start_date && $end_date
                        ? ($start_date === $end_date ? esc($start_date) : esc($start_date) . ' &ndash; ' . esc($end_date))
                        : 'Semua periode' ?>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?= base_url($exportBase . '/export-excel') . $exportQuery ?>" class="btn btn-outline">
                    <i class="fas fa-file-excel text-xs text-emerald-600"></i>
                    <span class="hidden sm:inline">Excel</span>
                </a>
                <a href="<?= base_url($exportBase . '/export-pdf') . $exportQuery ?>" target="_blank" class="btn btn-primary">
                    <i class="fas fa-file-pdf text-xs"></i>
                    <span class="hidden sm:inline">PDF</span>
                </a>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <?php foreach ($presets as $value => $label): ?>
                <?php
                $q = http_build_query(array_filter([
                    'filter' => $value,
                    'lembaga_id' => $current_lembaga ?? null,
                ], fn ($v) => $v !== null && $v !== ''));
                ?>
                <a href="<?= base_url($action) . '?' . $q ?>"
                   class="btn btn-sm <?= $filter === $value ? 'btn-primary' : 'btn-outline' ?> !h-8 !px-3 !text-xs">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="GET" action="<?= base_url($action) ?>" class="flex flex-wrap items-end gap-3 border-t pt-4">
            <div class="space-y-1.5">
                <label class="label !text-xs text-muted-foreground">Periode</label>
                <select name="filter" class="input h-9 w-36">
                    <option value="daily" <?= $filter === 'daily' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="weekly" <?= $filter === 'weekly' ? 'selected' : '' ?>>7 Hari</option>
                    <option value="monthly" <?= $filter === 'monthly' ? 'selected' : '' ?>>30 Hari</option>
                    <option value="range" <?= $filter === 'range' ? 'selected' : '' ?>>Rentang</option>
                    <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Semua</option>
                </select>
            </div>
            <div class="space-y-1.5">
                <label class="label !text-xs text-muted-foreground">Dari</label>
                <input type="date" name="start_date" value="<?= esc((string) $start_date) ?>" class="input h-9 w-40">
            </div>
            <div class="space-y-1.5">
                <label class="label !text-xs text-muted-foreground">Sampai</label>
                <input type="date" name="end_date" value="<?= esc((string) $end_date) ?>" class="input h-9 w-40">
            </div>
            <?php if (!empty($lembagas)): ?>
            <div class="space-y-1.5">
                <label class="label !text-xs text-muted-foreground">Lembaga</label>
                <select name="lembaga_id" class="input h-9 w-48">
                    <option value="">Semua lembaga</option>
                    <?php foreach ($lembagas as $l): ?>
                        <option value="<?= (int) $l['id'] ?>" <?= (int) ($current_lembaga ?? 0) === (int) $l['id'] ? 'selected' : '' ?>><?= esc($l['nama_lembaga']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary h-9">
                <i class="fas fa-filter text-xs"></i>Terapkan
            </button>
            <a href="<?= base_url($action) ?>" class="btn btn-ghost h-9">
                <i class="fas fa-rotate-left text-xs"></i>Reset
            </a>
        </form>
    </div>
</div>
