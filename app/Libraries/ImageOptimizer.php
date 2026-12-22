<?php

namespace App\Libraries;

use Config\Services;

class ImageOptimizer
{
    /**
     * Optimize an uploaded image file
     * 
     * @param string $path Full path to the image
     * @param int $maxWidth Maximum width
     * @param int $quality Compression quality (0-100)
     * @return bool
     */
    public static function optimize(string $path, int $maxWidth = 1200, int $quality = 75): bool
    {
        if (!file_exists($path)) {
            return false;
        }

        // Check if it's an image
        $mime = mime_content_type($path);
        if (!str_contains($mime, 'image')) {
            return false;
        }

        // Avoid optimizing animated GIFs
        if ($mime === 'image/gif') {
            return true;
        }

        $image = Services::image();
        
        try {
            // Get current dimensions
            $info = $image->withFile($path)->getFile()->getProperties();
            $width = $info['width'];

            $img = $image->withFile($path);

            // Resize if wider than maxWidth
            if ($width > $maxWidth) {
                $img->resize($maxWidth, $maxWidth, true, 'width');
            }

            // Save with compression
            return $img->save($path, $quality);
            
        } catch (\Exception $e) {
            log_message('error', 'ImageOptimizer Error: ' . $e->getMessage());
            return false;
        }
    }
}
