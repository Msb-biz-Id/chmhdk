<?php
/**
 * Renders a list of attachment chips.
 * Variables: $files (array of filenames), optional $compact (bool)
 */
$files = $files ?? [];
$compact = $compact ?? false;
?>
<?php if (!empty($files)): ?>
<div class="flex flex-wrap gap-2">
    <?php foreach ($files as $file): ?>
        <a href="<?= attachments_url($file) ?>" target="_blank" rel="noopener noreferrer"
           class="<?= $compact ? 'inline-flex items-center gap-1 rounded-md border bg-background px-2 py-1 text-[10px] font-medium hover:bg-accent' : 'inline-flex items-center gap-2 rounded-lg border bg-background px-3 py-2 text-xs font-medium hover:bg-accent transition-colors' ?>">
            <i class="fas fa-paperclip text-[10px] text-primary"></i>
            <span class="max-w-[180px] truncate"><?= esc($file) ?></span>
        </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
