<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Centralized upload handler: multi-file, size/type limits, and content scanning.
 */
class UploadService
{
    public const MAX_FILES_DEFAULT = 5;
    public const MAX_SIZE_MB_DEFAULT = 2;

    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx'];

    protected const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    protected const DOC_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    public static function maxFiles(): int
    {
        $value = (int) env('uploads.maxFiles', self::MAX_FILES_DEFAULT);
        return max(1, min(10, $value));
    }

    public static function maxSizeMb(): int
    {
        $value = (int) env('uploads.maxSizeMB', self::MAX_SIZE_MB_DEFAULT);
        return max(1, min(10, $value));
    }

    public static function limitsText(): string
    {
        return 'Maks ' . self::maxFiles() . ' file, ' . self::maxSizeMb() . 'MB per file. Format: JPG, PNG, GIF, WEBP, PDF, DOC, DOCX.';
    }

    /**
     * Normalize the value from $request->getFiles() into a list of UploadedFile.
     * Supports single file, single-name array, and multi-file array.
     */
    public static function collectInput($input): array
    {
        if ($input === null) {
            return [];
        }

        if ($input instanceof UploadedFile) {
            return [$input];
        }

        if (!is_array($input)) {
            return [];
        }

        $files = [];
        foreach ($input as $item) {
            if ($item instanceof UploadedFile) {
                if ($item->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $files[] = $item;
            } elseif (is_array($item)) {
                if (($item['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if (isset($item['tmp_name']) && is_string($item['tmp_name'])) {
                    $files[] = new UploadedFile($item['tmp_name'], $item['name'] ?? '', $item['type'] ?? '', $item['error'] ?? 0, $item['size'] ?? 0);
                }
            }
        }

        return $files;
    }

    /**
     * Validate and move files. Returns ['valid'=>bool,'files'=>string[],'error'=>?string].
     */
    public function handle($input, string $prefix, Security $security): array
    {
        $files = self::collectInput($input);

        if (count($files) > self::maxFiles()) {
            return ['valid' => false, 'files' => [], 'error' => 'Maksimal ' . self::maxFiles() . ' file lampiran.'];
        }

        $saved = [];
        $maxBytes = self::maxSizeMb() * 1024 * 1024;

        $fail = function (string $message) use (&$saved): array {
            foreach ($saved as $name) {
                $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $name;
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            return ['valid' => false, 'files' => [], 'error' => $message];
        };

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid() || $file->hasMoved()) {
                return $fail('File tidak valid atau gagal diunggah.');
            }

            if ($file->getSize() > $maxBytes) {
                return $fail('Ukuran file melebihi batas ' . self::maxSizeMb() . 'MB.');
            }

            $validation = $security->validateUploadedFile($file, ['image', 'document']);
            if (!$validation['valid']) {
                return $fail($validation['error']);
            }

            $original = (string) $file->getClientName();
            if (!self::isSafeOriginalName($original)) {
                return $fail('Nama file tidak valid.');
            }

            $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
            if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                return $fail('Ekstensi file tidak diizinkan.');
            }

            $newName = $security->generateSecureFilename($original, $prefix);
            if (!self::isSafeStoredName($newName)) {
                return $fail('Nama file hasil tidak valid.');
            }

            $targetDir = FCPATH . 'uploads';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }

            if (!$file->move($targetDir, $newName)) {
                log_message('error', 'Upload move failed: ' . $file->getErrorString());
                return $fail('Gagal menyimpan file.');
            }

            $fullPath = $targetDir . DIRECTORY_SEPARATOR . $newName;
            @chmod($fullPath, 0644);

            // Second-pass verification on stored file to catch TOCTOU/magic mismatches
            if (!$this->verifyStoredFile($fullPath, $extension)) {
                @unlink($fullPath);
                return $fail('File tidak lolos verifikasi keamanan.');
            }

            ImageOptimizer::optimize($fullPath);
            $saved[] = $newName;
        }

        return ['valid' => true, 'files' => $saved, 'error' => null];
    }

    protected function verifyStoredFile(string $path, string $extension): bool
    {
        if (!is_file($path) || is_link($path)) {
            return false;
        }

        if (filesize($path) > self::maxSizeMb() * 1024 * 1024) {
            return false;
        }

        $mime = mime_content_type($path) ?: '';
        $isImage = in_array($mime, self::IMAGE_MIMES, true);
        $isDoc = in_array($mime, self::DOC_MIMES, true);

        if (!$isImage && !$isDoc) {
            return false;
        }

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            if (!$isImage) {
                return false;
            }
            if (@getimagesize($path) === false) {
                return false;
            }
        }

        if (in_array($extension, ['pdf', 'doc', 'docx'], true) && !$isDoc) {
            return false;
        }

        $content = (string) file_get_contents($path);
        if (preg_match('/<\?php|<\?=|\b(eval|exec|system|shell_exec|passthru|popen|proc_open)\s*\(/i', $content)) {
            log_message('critical', 'UploadService: PHP payload detected in ' . basename($path));
            return false;
        }
        if (preg_match('/<script\b[^>]*>/i', $content)) {
            log_message('warning', 'UploadService: script tag detected in ' . basename($path));
            return false;
        }

        return true;
    }

    public static function isSafeOriginalName(string $name): bool
    {
        if ($name === '' || strlen($name) > 200) {
            return false;
        }
        if (str_contains($name, "\0") || preg_match('/[\/\\\\]/', $name)) {
            return false;
        }
        if (preg_match('/\.(php\d?|phtml|phar|asp|aspx|jsp|exe|sh|bat|cmd|htaccess)($|\.)/i', $name)) {
            return false;
        }
        if (preg_match('/\.(php|phtml|phar)\./i', $name)) {
            return false;
        }
        return true;
    }

    public static function isSafeStoredName(string $name): bool
    {
        return (bool) preg_match('/^[a-z0-9_\-]+\.(jpg|jpeg|png|gif|webp|pdf|doc|docx)$/i', $name);
    }

    /**
     * Encode filenames into the lampiran column (JSON array).
     */
    public static function encode(array $files): string
    {
        $clean = [];
        foreach ($files as $f) {
            if (is_string($f) && self::isSafeStoredName(basename($f))) {
                $clean[] = basename($f);
            }
        }
        return $clean ? json_encode(array_values($clean)) : '';
    }

    /**
     * Decode lampiran column, supporting legacy single filename and JSON list.
     */
    public static function decode($value): array
    {
        if (empty($value)) {
            return [];
        }
        $value = trim((string) $value);
        if (str_starts_with($value, '[')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return array_values(array_filter($decoded, fn ($f) => is_string($f) && self::isSafeStoredName(basename($f))));
            }
            return [];
        }
        return self::isSafeStoredName(basename($value)) ? [basename($value)] : [];
    }

    public static function deleteAll($value): void
    {
        foreach (self::decode($value) as $name) {
            $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $name;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
