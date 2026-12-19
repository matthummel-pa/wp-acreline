<?php

namespace App\Support;

/**
 * Named color styles for Customize → Colors and the demo style switcher.
 */
class ColorSchemes
{
    /**
     * Free styles: Forest, Navy, Charcoal. Acreline Pro adds five more through the
     * acreline/color_schemes filter (app/pro__premium_only/pro.php).
     *
     * @return array<string, array{label: string, accent: string, paper: string, ink: string}>
     */
    public static function all(): array
    {
        $free = [
            'forest' => [
                'label' => __('Forest', 'acreline'),
                'accent' => '#1f6b4a',
                'paper' => '#f5f4f1',
                'ink' => '#141210',
            ],
            'navy' => [
                'label' => __('Navy', 'acreline'),
                'accent' => '#1e3a5f',
                'paper' => '#f3f2ee',
                'ink' => '#12151a',
            ],
            'charcoal' => [
                'label' => __('Charcoal', 'acreline'),
                'accent' => '#2c2a28',
                'paper' => '#f4f2ee',
                'ink' => '#141210',
            ],
        ];

        $schemes = apply_filters('acreline/color_schemes', $free);

        return is_array($schemes) && isset($schemes['forest']) ? $schemes : $free;
    }

    public static function defaultKey(): string
    {
        return 'forest';
    }

    public static function currentKey(): string
    {
        $key = sanitize_key((string) get_theme_mod('ks_color_scheme', self::defaultKey()));

        return array_key_exists($key, self::all()) ? $key : self::defaultKey();
    }

    /**
     * @return array{label: string, accent: string, paper: string, ink: string}
     */
    public static function current(): array
    {
        $all = self::all();

        return $all[self::currentKey()];
    }

    /**
     * @return list<string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function sanitizeKey($value): string
    {
        $value = sanitize_key((string) $value);

        return array_key_exists($value, self::all()) ? $value : self::defaultKey();
    }

    /**
     * Hex palette for Gutenberg. Keep these hex (not oklch) so the color picker can apply them.
     *
     * @return list<array{slug: string, color: string, name: string}>
     */
    public static function gutenbergPalette(): array
    {
        $palette = [];
        foreach (self::all() as $key => $scheme) {
            $palette[] = [
                'slug' => $key,
                'color' => $scheme['accent'],
                'name' => $scheme['label'],
            ];
        }
        $forest = self::all()['forest'];
        $palette[] = [
            'slug' => 'paper',
            'color' => $forest['paper'],
            'name' => __('Paper', 'acreline'),
        ];
        $palette[] = [
            'slug' => 'ink',
            'color' => $forest['ink'],
            'name' => __('Ink', 'acreline'),
        ];
        $palette[] = [
            'slug' => 'white',
            'color' => '#ffffff',
            'name' => __('White', 'acreline'),
        ];

        return $palette;
    }

    /**
     * @return array<string, array{label: string, accent: string, paper: string, ink: string, css: string}>
     */
    public static function forJs(): array
    {
        $out = [];
        foreach (self::all() as $key => $scheme) {
            $out[$key] = $scheme + [
                'css' => Identity::cssFromPalette($scheme['accent'], $scheme['paper'], $scheme['ink']),
            ];
        }

        return $out;
    }
}
