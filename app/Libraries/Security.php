<?php

namespace App\Libraries;

use CodeIgniter\Files\File;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Security Library for Anti-Webshell and Advanced File Validation
 */
class Security
{
    /**
     * Dangerous file extensions that should never be uploaded
     */
    protected array $dangerousExtensions = [
        'php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'phar',
        'exe', 'sh', 'bash', 'bat', 'cmd', 'com', 'cgi', 'pl', 'py',
        'asp', 'aspx', 'jsp', 'jspx', 'cfm', 'htaccess', 'htpasswd',
        'shtml', 'shtm', 'inc', 'config', 'ini',
    ];

    /**
     * Allowed MIME types for uploads
     */
    protected array $allowedMimeTypes = [
        'image' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
        ],
        'document' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ],
    ];

    /**
     * Webshell signatures to detect
     */
    protected array $webshellPatterns = [
        '/\b(eval|exec|system|shell_exec|passthru|popen|proc_open)\s*\(/i',
        '/\b(base64_decode|str_rot13|gzinflate|gzuncompress|gzdecode)\s*\(/i',
        '/\$_(GET|POST|REQUEST|COOKIE|SERVER|FILES)\s*\[/i',
        '/<\?php/i',
        '/<\?=/i',
        '/<script[^>]*>.*?<\/script>/is',
        '/\bcreate_function\s*\(/i',
        '/\bassert\s*\(/i',
        '/\bpreg_replace\s*\([^)]*\/[a-z]*e[a-z]*\s*,/i',
        '/\binclude(_once)?\s*\(/i',
        '/\brequire(_once)?\s*\(/i',
        '/\bcall_user_func(_array)?\s*\(/i',
        '/\bfile_(get|put)_contents\s*\(/i',
        '/\bfopen\s*\(/i',
        '/\bfwrite\s*\(/i',
        '/\bchmod\s*\(/i',
        '/\bmove_uploaded_file\s*\(/i',
        '/\bcurl_exec\s*\(/i',
        '/\bfsockopen\s*\(/i',
    ];

    /**
     * Validate uploaded file for security threats
     *
     * @param File|string $file File object or path
     * @param array $allowedTypes Types: 'image', 'document', or specific MIME types
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public function validateUploadedFile($file, array $allowedTypes = ['image', 'document']): array
    {
        if (is_string($file)) {
            if (!file_exists($file)) {
                return ['valid' => false, 'error' => 'File tidak ditemukan.'];
            }
            $filePath = $file;
            $fileName = basename($file);
        } else {
            if (!$file instanceof File || ($file instanceof UploadedFile && !$file->isValid())) {
                return ['valid' => false, 'error' => $file instanceof UploadedFile ? $file->getErrorString() : 'File tidak valid.'];
            }
            $filePath = ($file instanceof UploadedFile) ? ($file->getTempName() ?: $file->getPathname()) : $file->getPathname();
            $fileName = ($file instanceof UploadedFile) ? $file->getClientName() : $file->getFilename();
        }

        // 1. Check extension
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (in_array($extension, $this->dangerousExtensions)) {
            log_message('warning', "Security: Blocked dangerous extension upload: {$fileName}");
            return ['valid' => false, 'error' => 'Tipe file tidak diizinkan untuk keamanan.'];
        }

        // 2. Validate MIME type
        $mimeType = mime_content_type($filePath);
        $allowedMimes = $this->buildAllowedMimeList($allowedTypes);
        
        if (!in_array($mimeType, $allowedMimes)) {
            log_message('warning', "Security: Invalid MIME type: {$mimeType} for file {$fileName}");
            return ['valid' => false, 'error' => 'Tipe file tidak sesuai dengan yang diizinkan.'];
        }

        // 3. Check for double extensions
        if (preg_match('/\.(php|phtml|php\d|phar)\./i', $fileName)) {
            log_message('warning', "Security: Double extension detected: {$fileName}");
            return ['valid' => false, 'error' => 'Format nama file tidak valid.'];
        }

        // 4. Check maximum file size BEFORE reading contents to prevent DOS
        $maxMb = UploadService::maxSizeMb();
        $maxSize = $maxMb * 1024 * 1024;
        if (filesize($filePath) > $maxSize) {
            return ['valid' => false, 'error' => 'Ukuran file melebihi batas maksimal (' . $maxMb . 'MB).'];
        }

        // 5. Scan file content for webshell signatures
        $fileContent = (string) file_get_contents($filePath);
        if ($this->containsWebshell($fileContent)) {
            log_message('critical', "Security: Webshell detected in upload: {$fileName}");
            return ['valid' => false, 'error' => 'File mengandung konten berbahaya.'];
        }

        // 6. Additional image validation - verify it's actually an image
        if (in_array('image', $allowedTypes) && str_starts_with($mimeType, 'image/')) {
            $imageInfo = @getimagesize($filePath);
            if ($imageInfo === false) {
                log_message('warning', "Security: Invalid image file: {$fileName}");
                return ['valid' => false, 'error' => 'File gambar tidak valid.'];
            }
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Check if content contains webshell signatures
     */
    public function containsWebshell(string $content): bool
    {
        foreach ($this->webshellPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Generate secure filename
     */
    public function generateSecureFilename(string $originalName, string $prefix = ''): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        
        // Validate extension one more time
        if (in_array($extension, $this->dangerousExtensions)) {
            $extension = 'txt'; // Force safe extension
        }
        
        $randomName = bin2hex(random_bytes(16));
        $timestamp = time();
        
        return ($prefix ? $prefix . '_' : '') . $timestamp . '_' . $randomName . '.' . $extension;
    }

    /**
     * Rate limit check using cache
     */
    public function checkRateLimit(string $key, int $maxAttempts = 5, int $decaySeconds = 60): bool
    {
        $cache = \Config\Services::cache();
        $attempts = $cache->get($key) ?? 0;

        if ($attempts >= $maxAttempts) {
            log_message('warning', "Security: Rate limit exceeded for key: {$key}");
            return false;
        }

        $cache->save($key, $attempts + 1, $decaySeconds);
        return true;
    }

    /**
     * Build allowed MIME list from type categories
     */
    protected function buildAllowedMimeList(array $types): array
    {
        $mimes = [];
        
        foreach ($types as $type) {
            if (isset($this->allowedMimeTypes[$type])) {
                $mimes = array_merge($mimes, $this->allowedMimeTypes[$type]);
            } elseif (is_string($type) && str_contains($type, '/')) {
                $mimes[] = $type;
            }
        }
        
        return array_unique($mimes);
    }

    /**
     * Generate random token
     */
    public function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }
}
