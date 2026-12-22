<?php

use App\Models\SettingsModel;

/**
 * Get appearance color from database settings
 */
function get_appearance_color($key, $default = '#10b981')
{
    static $settings = null;

    if ($settings === null) {
        $model = new SettingsModel();
        $settings = array_merge(
            $model->getAppearanceSettings(),
            $model->getUISettings()
        );
    }

    return $settings[$key] ?? $default;
}

/**
 * Convert hex color to "r g b" triple for CSS variables.
 */
function hex_to_rgb_triple(?string $hex, string $fallback = '24 24 27'): string
{
    $hex = trim((string) $hex);
    if ($hex === '') {
        return $fallback;
    }

    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
        return $fallback;
    }

    return hexdec(substr($hex, 0, 2)) . ' ' . hexdec(substr($hex, 2, 2)) . ' ' . hexdec(substr($hex, 4, 2));
}

/**
 * Get all CSS variables for dynamic colors (shadcn tokens).
 */
function get_css_variables()
{
    $primary = get_appearance_color('primary_color', '#3B82F6');
    $secondary = get_appearance_color('secondary_color', '#f4f4f5');
    $accent = get_appearance_color('accent_color', '#f4f4f5');
    $danger = get_appearance_color('danger_color', '#dc2626');
    $success = get_appearance_color('success_color', '#16a34a');
    $warning = get_appearance_color('warning_color', '#d97706');
    $background = get_appearance_color('background_color', '#ffffff');
    $card = get_appearance_color('card_color', '#ffffff');
    $foreground = get_appearance_color('text_primary', '#18181b');
    $mutedForeground = get_appearance_color('text_secondary', '#71717a');
    $border = get_appearance_color('border_color', '#e4e4e7');

    $tokens = [
        'background' => hex_to_rgb_triple($background, '255 255 255'),
        'foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'card' => hex_to_rgb_triple($card, '255 255 255'),
        'card-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'popover' => hex_to_rgb_triple($card, '255 255 255'),
        'popover-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'primary' => hex_to_rgb_triple($primary, '24 24 27'),
        'primary-foreground' => '250 250 250',
        'secondary' => hex_to_rgb_triple($secondary, '244 244 245'),
        'secondary-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'muted' => '244 244 245',
        'muted-foreground' => hex_to_rgb_triple($mutedForeground, '113 113 122'),
        'accent' => hex_to_rgb_triple($accent, '244 244 245'),
        'accent-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'destructive' => hex_to_rgb_triple($danger, '220 38 38'),
        'destructive-foreground' => '250 250 250',
        'success' => hex_to_rgb_triple($success, '22 163 74'),
        'success-foreground' => '250 250 250',
        'warning' => hex_to_rgb_triple($warning, '217 119 6'),
        'warning-foreground' => '250 250 250',
        'border' => hex_to_rgb_triple($border, '228 228 231'),
        'input' => hex_to_rgb_triple($border, '228 228 231'),
        'ring' => hex_to_rgb_triple($primary, '24 24 27'),
        'sidebar' => '250 250 250',
        'sidebar-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'sidebar-foreground-muted' => hex_to_rgb_triple($mutedForeground, '113 113 122'),
        'sidebar-hover' => '244 244 245',
        'sidebar-active' => '244 244 245',
        'sidebar-active-foreground' => hex_to_rgb_triple($foreground, '24 24 27'),
        'sidebar-border' => hex_to_rgb_triple($border, '228 228 231'),
    ];

    $css = '';
    foreach ($tokens as $key => $value) {
        $css .= "--{$key}: {$value}; ";
    }

    return $css;
}
