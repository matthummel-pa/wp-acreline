<?php

namespace App\Support;

class Typography
{
    /**
     * Popular realtor-site sans-serifs. Inter is the default — widely used
     * on modern brokerage and listing sites for both UI and headlines.
     * Faces are self-hosted from resources/css/fonts.css (bin/build-fonts.mjs).
     *
     * Free fonts: Inter, DM Sans, Source Sans 3. Acreline Pro adds seven more
     * through the acreline/fonts filter (app/pro__premium_only/pro.php).
     *
     * @return array<string, array{label: string, stack: string}>
     */
    public static function fonts(): array
    {
        $free = [
            'inter' => [
                'label' => 'Inter',
                'stack' => '"Inter", system-ui, sans-serif',
            ],
            'dm-sans' => [
                'label' => 'DM Sans',
                'stack' => '"DM Sans", system-ui, sans-serif',
            ],
            'source-sans-3' => [
                'label' => 'Source Sans 3',
                'stack' => '"Source Sans 3", system-ui, sans-serif',
            ],
        ];

        $fonts = apply_filters('acreline/fonts', $free);

        return is_array($fonts) && isset($fonts['inter']) ? $fonts : $free;
    }

    /**
     * @return array<string, array{label: string, default: string, css: string}>
     */
    public static function roles(): array
    {
        return [
            'heading' => ['label' => 'Headings (H1–H4, prices, brand)', 'default' => 'inter', 'css' => '--ff-display'],
            'body' => ['label' => 'Body copy', 'default' => 'inter', 'css' => '--ff-body'],
            'nav' => ['label' => 'Navigation', 'default' => 'inter', 'css' => '--ff-nav'],
            'button' => ['label' => 'Buttons', 'default' => 'inter', 'css' => '--ff-button'],
            'label' => ['label' => 'Labels, eyebrows, and meta', 'default' => 'inter', 'css' => '--ff-mono'],
        ];
    }

    public static function option(string $role): string
    {
        $roles = self::roles();
        $default = $roles[$role]['default'] ?? 'inter';
        $value = (string) get_theme_mod('ks_font_'.$role, $default);

        return array_key_exists($value, self::fonts()) ? $value : $default;
    }

    public static function stack(string $role): string
    {
        $fonts = self::fonts();
        $key = self::option($role);

        return $fonts[$key]['stack'];
    }

    public static function baseSize(): int
    {
        $size = (int) get_theme_mod('ks_font_size', 16);

        return max(14, min(20, $size));
    }

    public static function headingWeight(): int
    {
        $weight = (int) get_theme_mod('ks_heading_weight', 700);

        return in_array($weight, [500, 600, 700], true) ? $weight : 700;
    }

    public static function cssVariables(): string
    {
        $lines = [];
        foreach (self::roles() as $role => $def) {
            $lines[] = $def['css'].':'.self::stack($role).';';
        }
        $lines[] = '--font-size-base:'.self::baseSize().'px;';
        $lines[] = '--fw-heading:'.self::headingWeight().';';

        return ':root{'.implode('', $lines).'}';
    }

    /**
     * @return array<string, string>
     */
    public static function stacksForJs(): array
    {
        $out = [];
        foreach (self::fonts() as $key => $font) {
            $out[$key] = $font['stack'];
        }

        return $out;
    }
}
