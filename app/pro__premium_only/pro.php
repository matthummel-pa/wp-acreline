<?php

/**
 * Acreline Pro.
 *
 * Everything in this folder is Pro-only. Freemius removes the folder when it
 * generates the free version, and bin/build-theme-zip.sh removes it from the
 * local free zip. functions.php loads this file only when acreline_is_pro().
 *
 * Pro adds:
 * - five more color styles (Clay, Burgundy, Harvest, Lake, Orchard)
 * - seven more self-hosted fonts
 * - Tools → Block Generator (no-code custom blocks)
 * - Theme Settings → Create a ticket (Theme Desk support tickets)
 */

namespace App;

defined('ABSPATH') || exit;

const ACRELINE_PRO_LOADED = true;

add_filter('acreline/color_schemes', function (array $schemes): array {
    return array_merge($schemes, [
        'clay' => [
            'label' => __('Clay', 'acreline'),
            'accent' => '#9a4324',
            'paper' => '#f6f1ea',
            'ink' => '#1c1612',
        ],
        'burgundy' => [
            'label' => __('Burgundy', 'acreline'),
            'accent' => '#722f37',
            'paper' => '#f6f1ee',
            'ink' => '#1a1214',
        ],
        'harvest' => [
            'label' => __('Harvest', 'acreline'),
            'accent' => '#7a5b14',
            'paper' => '#f7f3e8',
            'ink' => '#1a160c',
        ],
        'lake' => [
            'label' => __('Lake', 'acreline'),
            'accent' => '#0e5f5c',
            'paper' => '#f0f4f3',
            'ink' => '#101716',
        ],
        'orchard' => [
            'label' => __('Orchard', 'acreline'),
            'accent' => '#5c3d6e',
            'paper' => '#f5f1f4',
            'ink' => '#161218',
        ],
    ]);
});

add_filter('acreline/fonts', function (array $fonts): array {
    return array_merge($fonts, [
        'plus-jakarta-sans' => [
            'label' => 'Plus Jakarta Sans',
            'stack' => '"Plus Jakarta Sans", system-ui, sans-serif',
        ],
        'manrope' => [
            'label' => 'Manrope',
            'stack' => '"Manrope", system-ui, sans-serif',
        ],
        'montserrat' => [
            'label' => 'Montserrat',
            'stack' => '"Montserrat", system-ui, sans-serif',
        ],
        'poppins' => [
            'label' => 'Poppins',
            'stack' => '"Poppins", system-ui, sans-serif',
        ],
        'nunito-sans' => [
            'label' => 'Nunito Sans',
            'stack' => '"Nunito Sans", system-ui, sans-serif',
        ],
        'outfit' => [
            'label' => 'Outfit',
            'stack' => '"Outfit", system-ui, sans-serif',
        ],
        'lato' => [
            'label' => 'Lato',
            'stack' => '"Lato", system-ui, sans-serif',
        ],
    ]);
});

require_once __DIR__.'/block-generator.php';
require_once __DIR__.'/support-tickets.php';
