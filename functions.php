<?php

use App\Providers\ThemeServiceProvider;
use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(wp_kses(
        __('Error locating autoloader. Please run <code>composer install</code>.', 'acreline'),
        ['code' => []]
    ));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Licensing and updates (Freemius)
|--------------------------------------------------------------------------
|
| Own-site sales use Freemius the same way Cobble & Candle does (docs/FREEMIUS.md).
| The SDK is a Composer dependency. Per Freemius, this init lives at the top of
| functions.php and the array is passed to fs_dynamic_init() literally.
|
| Paste the product id and public key below (Freemius → Product → SDK Integration).
| The public key is not a secret. Never put the secret key or an API token in this file.
| Leave either value empty and the init stays off, so a dev checkout and the
| concept demo run with no license screen. wp-config.php or an earlier plugin
| may define the constants first; an empty id turns Freemius off.
|
| Acreline is freemium. This repo is the Pro build. Code in folders or files whose
| name ends in __premium_only is Pro-only: Freemius strips it when it generates the
| free version, and bin/build-theme-zip.sh does the same for the local free zip.
| acreline_is_pro() is the one gate. An expired license stops updates and support;
| Pro features keep working as long as "Block features after expiry" stays off on
| the Freemius plan (docs/FREEMIUS.md).
|
*/

if (! defined('ACRELINE_FREEMIUS_ID')) {
    define('ACRELINE_FREEMIUS_ID', '48939');
}

if (! defined('ACRELINE_FREEMIUS_PUBLIC_KEY')) {
    define('ACRELINE_FREEMIUS_PUBLIC_KEY', 'pk_bb4503a204f93db9c1c17e3198051');
}

// Checkout plan. Cobble's shop overlay opens one plan and picks the price by license count.
// Pro plan id from Freemius → Plans (the Free plan is 86432).
if (! defined('ACRELINE_FREEMIUS_PLAN_ID')) {
    define('ACRELINE_FREEMIUS_PLAN_ID', '86437');
}

// If Freemius gives each license tier its own plan id, paste those here.
// If there is only one plan, leave these empty. acreline_freemius_plans() then uses ACRELINE_FREEMIUS_PLAN_ID.
if (! defined('ACRELINE_FREEMIUS_PLAN_SINGLE')) {
    define('ACRELINE_FREEMIUS_PLAN_SINGLE', '');
}

if (! defined('ACRELINE_FREEMIUS_PLAN_FIVE')) {
    define('ACRELINE_FREEMIUS_PLAN_FIVE', '');
}

if (! defined('ACRELINE_FREEMIUS_PLAN_UNLIMITED')) {
    define('ACRELINE_FREEMIUS_PLAN_UNLIMITED', '');
}

if (! function_exists('acreline_freemius_plans')) {
    /**
     * Pricing ladder matching Cobble & Candle: one annual plan, three license sizes.
     *
     * Prices are the public shop amounts. An expired license stops updates and support only.
     *
     * @return list<array{key: string, id: string, label: string, licenses: int, price: string}>
     */
    function acreline_freemius_plans(): array
    {
        $shared = (string) ACRELINE_FREEMIUS_PLAN_ID;
        $tiers = [
            ['key' => 'single', 'id' => (string) ACRELINE_FREEMIUS_PLAN_SINGLE, 'label' => __('1 site', 'acreline'), 'licenses' => 1, 'price' => '$59.99'],
            ['key' => 'five', 'id' => (string) ACRELINE_FREEMIUS_PLAN_FIVE, 'label' => __('5 sites', 'acreline'), 'licenses' => 5, 'price' => '$99.99'],
            ['key' => 'unlimited', 'id' => (string) ACRELINE_FREEMIUS_PLAN_UNLIMITED, 'label' => __('Unlimited sites', 'acreline'), 'licenses' => 0, 'price' => '$199.99'],
        ];

        foreach ($tiers as $index => $tier) {
            if ($tier['id'] === '') {
                $tiers[$index]['id'] = $shared;
            }
        }

        return $tiers;
    }
}

if (! function_exists('acreline_fs')) {
    /**
     * The Freemius instance, or null until the product id and public key are set.
     *
     * Account and license live under Appearance (themes.php). Support stays on
     * Theme Settings → Support, not a Freemius forum tab.
     *
     * @return Freemius|null
     */
    function acreline_fs()
    {
        global $acreline_fs;

        $id = (string) ACRELINE_FREEMIUS_ID;
        $key = (string) ACRELINE_FREEMIUS_PUBLIC_KEY;
        $configured = $id !== ''
            && ctype_digit($id)
            && preg_match('/^pk_[A-Za-z0-9]{8,}$/', $key) === 1
            && function_exists('fs_dynamic_init');

        if (function_exists('apply_filters')) {
            // acreline/freemius_enabled: return false to skip the license screen (concept demo).
            $configured = (bool) apply_filters('acreline/freemius_enabled', $configured);
        }

        if (! $configured) {
            return null;
        }

        if (! isset($acreline_fs)) {
            // The array is inline on purpose. Freemius reads it from this file.
            $acreline_fs = fs_dynamic_init([
                // Literal values: the Freemius deployment scanner reads this array from the
                // file and rejects the zip when id or public_key is a constant (1.6.1).
                'id' => '48939',
                'slug' => 'acreline',
                'type' => 'theme',
                'public_key' => 'pk_bb4503a204f93db9c1c17e3198051',
                // Freemius flips is_premium to false in the free version it generates.
                'is_premium' => true,
                'premium_suffix' => 'Pro',
                'has_premium_version' => true,
                'has_addons' => false,
                'has_paid_plans' => true,
                'is_org_compliant' => false,
                // Our own screen, not 'themes.php': until the site opts in, Freemius replaces
                // this menu item, and that removed every screen under Appearance.
                'menu' => [
                    'slug' => 'acreline-settings',
                    'parent' => ['slug' => 'themes.php'],
                    'account' => true,
                    'support' => false,
                ],
            ]);
        }

        return $acreline_fs;
    }

    if (acreline_fs()) {
        do_action('acreline_fs_loaded');
    }
}

if (! function_exists('acreline_is_pro')) {
    /**
     * Whether Pro features run on this install.
     *
     * The free zip has no app/pro__premium_only folder, so it is always false there.
     * In the Pro zip with Freemius configured, a license (or trial) must allow premium code.
     * With Freemius off (dev checkout, concept demo), the Pro folder alone turns Pro on.
     * Filter: acreline/is_pro.
     */
    function acreline_is_pro(): bool
    {
        static $isPro = null;

        if ($isPro !== null) {
            return $isPro;
        }

        $hasProCode = is_file(__DIR__.'/app/pro__premium_only/pro.php');
        $fs = acreline_fs();
        $licensed = $fs === null ? true : (bool) $fs->can_use_premium_code();

        $isPro = (bool) apply_filters('acreline/is_pro', $hasProCode && $licensed);

        // The filter cannot load code the free zip does not ship.
        $isPro = $isPro && $hasProCode;

        return $isPro;
    }
}

if (! function_exists('acreline_is_concept_demo')) {
    /**
     * Whether this install is the author's concept demo (acreline.matthummel.com).
     *
     * Demo-only behavior keys off this: the fiction banner, the author credit, the
     * front-end color switcher, and seeding sample content on the first request.
     * Buyer sites get none of that by default; they can turn each one on in the
     * Customizer, and load sample content from the setup wizard or Tools.
     * True when the Acreline demo-bar plugin is active or the site runs on the demo
     * host. Filter: acreline/is_concept_demo.
     */
    function acreline_is_concept_demo(): bool
    {
        static $isDemo = null;

        if ($isDemo !== null) {
            return $isDemo;
        }

        $host = (string) wp_parse_url(home_url(), PHP_URL_HOST);
        $isDemo = (bool) apply_filters(
            'acreline/is_concept_demo',
            defined('ACDB_VERSION') || $host === 'acreline.matthummel.com'
        );

        return $isDemo;
    }
}

if (! function_exists('acreline_upgrade_url')) {
    /**
     * Where "Get Acreline Pro" links point: Freemius pricing when configured, the shop page otherwise.
     */
    function acreline_upgrade_url(): string
    {
        $fs = acreline_fs();

        if ($fs !== null) {
            return (string) $fs->get_upgrade_url();
        }

        return 'https://matthummel.com/product/acreline/';
    }
}

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters', 'post-types', 'admin', 'blocks', 'customizer', 'theme-settings', 'support-docs', 'theme-support', 'github', 'theme-updater', 'demo-content', 'marketplace', 'setup-wizard'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(wp_kses(
                sprintf(
                    /* translators: %s is replaced with the relative file path */
                    __('Error locating <code>%s</code> for inclusion.', 'acreline'),
                    esc_html($file)
                ),
                ['code' => []]
            ));
        }
    });

/*
|--------------------------------------------------------------------------
| Acreline Pro
|--------------------------------------------------------------------------
|
| Pro-only code lives in app/pro__premium_only/. The free version has no such
| folder. Loaded from this theme's own folder, never from a child theme.
|
*/

if (acreline_is_pro()) {
    require_once __DIR__.'/app/pro__premium_only/pro.php';
}
