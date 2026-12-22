<?php

use App\Libraries\UploadService;

if (! function_exists('attachments_list')) {
    /**
     * Return decoded list of safe attachment filenames from a lampiran column value.
     */
    function attachments_list($value): array
    {
        return UploadService::decode($value);
    }
}

if (! function_exists('attachments_url')) {
    function attachments_url(string $name): string
    {
        return base_url('uploads/' . rawurlencode(basename($name)));
    }
}

if (! function_exists('attachments_input_attrs')) {
    function attachments_input_attrs(): string
    {
        return 'accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx"';
    }
}

if (! function_exists('upload_limits_text')) {
    function upload_limits_text(): string
    {
        return UploadService::limitsText();
    }
}
