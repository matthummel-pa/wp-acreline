<?php

/**
 * Plugin Name:       Acreline Installer
 * Plugin URI:        https://matthummel.com/product/acreline/
 * Description:       Installs the free Acreline theme straight from its GitHub release, server to server, so your host's upload size limit never applies. Delete it once Acreline is installed.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Matt Hummel
 * Author URI:        https://matthummel.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       acreline-installer
 */
defined('ABSPATH') || exit;

define('ACRELINE_INSTALLER_VERSION', '1.0.0');

/** Theme folder the zip unpacks to. */
const ACRELINE_INSTALLER_SLUG = 'acreline';

/** What Acreline itself needs (style.css Requires PHP / Requires at least). */
const ACRELINE_INSTALLER_MIN_PHP = '8.3';
const ACRELINE_INSTALLER_MIN_WP = '6.6';

/**
 * Package the installer downloads. The latest numbered release always carries
 * acreline-free.zip, so this URL never needs a plugin update.
 */
function acreline_installer_package_url(): string
{
    $url = 'https://github.com/matthummel-pa/wp-acreline/releases/latest/download/acreline-free.zip';

    /**
     * Filters the theme zip the installer downloads.
     *
     * @param  string  $url  HTTPS URL of an installable theme zip with one top-level `acreline/` folder.
     */
    return (string) apply_filters('acreline_installer/package_url', $url);
}

/**
 * Screen URL, optionally with extra query args.
 *
 * @param  array<string, string>  $args
 */
function acreline_installer_screen_url(array $args = []): string
{
    return add_query_arg(array_merge(['page' => 'acreline-installer'], $args), admin_url('themes.php'));
}

/**
 * Reasons this host cannot run Acreline yet. Empty when it can.
 *
 * @return string[]
 */
function acreline_installer_blockers(): array
{
    $blockers = [];
    // Read at runtime: this plugin runs on PHP 7.4+, older than the theme it installs.
    $php = (string) phpversion();

    if (version_compare($php, ACRELINE_INSTALLER_MIN_PHP, '<')) {
        $blockers[] = sprintf(
            /* translators: 1: required PHP version, 2: current PHP version. */
            __('Acreline needs PHP %1$s or newer. This site runs PHP %2$s. Ask your host to switch the PHP version, then come back.', 'acreline-installer'),
            ACRELINE_INSTALLER_MIN_PHP,
            $php
        );
    }

    if (version_compare(get_bloginfo('version'), ACRELINE_INSTALLER_MIN_WP, '<')) {
        $blockers[] = sprintf(
            /* translators: 1: required WordPress version, 2: current WordPress version. */
            __('Acreline needs WordPress %1$s or newer. This site runs WordPress %2$s. Update WordPress first.', 'acreline-installer'),
            ACRELINE_INSTALLER_MIN_WP,
            get_bloginfo('version')
        );
    }

    return $blockers;
}

/**
 * Appearance → Install Acreline.
 */
function acreline_installer_menu(): void
{
    add_theme_page(
        __('Install Acreline', 'acreline-installer'),
        __('Install Acreline', 'acreline-installer'),
        'install_themes',
        'acreline-installer',
        'acreline_installer_render'
    );
}
add_action('admin_menu', 'acreline_installer_menu');

/**
 * "Install Acreline" link on the Plugins screen.
 *
 * @param  string[]  $links
 * @return string[]
 */
function acreline_installer_action_links(array $links): array
{
    if (current_user_can('install_themes')) {
        array_unshift($links, sprintf(
            '<a href="%s">%s</a>',
            esc_url(acreline_installer_screen_url()),
            esc_html__('Install Acreline', 'acreline-installer')
        ));
    }

    return $links;
}
add_filter('plugin_action_links_'.plugin_basename(__FILE__), 'acreline_installer_action_links');

/**
 * Open the installer screen right after a single activation.
 */
function acreline_installer_activate(): void
{
    set_transient('acreline_installer_redirect', get_current_user_id(), MINUTE_IN_SECONDS);
}
register_activation_hook(__FILE__, 'acreline_installer_activate');

function acreline_installer_maybe_redirect(): void
{
    $user_id = (int) get_transient('acreline_installer_redirect');

    // Only the admin who activated the plugin is sent to the installer.
    if (! $user_id || $user_id !== get_current_user_id()) {
        return;
    }

    delete_transient('acreline_installer_redirect');

    // Bulk activation and network admin keep WordPress's own screen.
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check of WordPress's own bulk-activate flag.
    if (wp_doing_ajax() || is_network_admin() || isset($_GET['activate-multi']) || ! current_user_can('install_themes')) {
        return;
    }

    wp_safe_redirect(acreline_installer_screen_url());
    exit;
}
add_action('admin_init', 'acreline_installer_maybe_redirect');

/**
 * Installer screen. Installing uses a nonce'd GET like core's update.php, so the
 * filesystem-credentials form (hosts without direct file access) posts back here.
 */
function acreline_installer_render(): void
{
    if (! current_user_can('install_themes')) {
        wp_die(esc_html__('Sorry, you are not allowed to install themes on this site.', 'acreline-installer'));
    }

    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only routes; the install branch checks the nonce.
    $action = isset($_GET['action']) ? sanitize_key(wp_unslash($_GET['action'])) : '';

    echo '<div class="wrap">';
    echo '<h1>'.esc_html__('Install Acreline', 'acreline-installer').'</h1>';

    if ($action === 'install') {
        check_admin_referer('acreline-installer-install');
        acreline_installer_run();
        echo '</div>';

        return;
    }

    $theme = wp_get_theme(ACRELINE_INSTALLER_SLUG);

    if ($theme->exists()) {
        acreline_installer_render_installed($theme);
        echo '</div>';

        return;
    }

    echo '<p>'.esc_html__('This downloads the free Acreline theme from its official GitHub release and installs it, server to server. Nothing is uploaded from your computer, so your host\'s upload size limit does not apply.', 'acreline-installer').'</p>';

    $blockers = acreline_installer_blockers();

    if ($blockers) {
        echo '<div class="notice notice-error inline">';
        foreach ($blockers as $blocker) {
            echo '<p>'.esc_html($blocker).'</p>';
        }
        echo '</div></div>';

        return;
    }

    printf(
        '<p><a class="button button-primary button-hero" href="%s">%s</a></p>',
        esc_url(wp_nonce_url(acreline_installer_screen_url(['action' => 'install']), 'acreline-installer-install')),
        esc_html__('Install Acreline', 'acreline-installer')
    );

    printf(
        '<p class="description">%s <code>%s</code></p>',
        esc_html__('Source:', 'acreline-installer'),
        esc_html(acreline_installer_package_url())
    );

    echo '<p>'.esc_html__('Bought Acreline Pro? Install the free theme here, activate it, then enter your license key under Appearance → Account. Freemius then offers the Pro version inside WordPress.', 'acreline-installer').'</p>';
    echo '</div>';
}

/**
 * Acreline is already on disk: offer activation, then cleanup.
 */
function acreline_installer_render_installed(WP_Theme $theme): void
{
    $active = get_template() === ACRELINE_INSTALLER_SLUG;

    echo '<div class="notice notice-success inline"><p>';
    printf(
        /* translators: %s: installed theme version. */
        esc_html__('Acreline %s is installed.', 'acreline-installer'),
        esc_html($theme->get('Version'))
    );
    echo '</p></div>';

    if (! $active && current_user_can('switch_themes')) {
        printf(
            '<p><a class="button button-primary" href="%s">%s</a></p>',
            esc_url(wp_nonce_url(
                add_query_arg(['action' => 'activate', 'stylesheet' => ACRELINE_INSTALLER_SLUG], admin_url('themes.php')),
                'switch-theme_'.ACRELINE_INSTALLER_SLUG
            )),
            esc_html__('Activate Acreline', 'acreline-installer')
        );
    }

    echo '<p>'.esc_html__('Theme updates arrive in Dashboard → Updates, so you can deactivate and delete this installer plugin now.', 'acreline-installer').'</p>';
}

/**
 * Download and unpack the theme with WordPress's own upgrader.
 */
function acreline_installer_run(): void
{
    if (acreline_installer_blockers()) {
        echo '<p>'.esc_html__('This site does not meet Acreline\'s requirements yet.', 'acreline-installer').' <a href="'.esc_url(acreline_installer_screen_url()).'">'.esc_html__('See why', 'acreline-installer').'</a></p>';

        return;
    }

    if (wp_get_theme(ACRELINE_INSTALLER_SLUG)->exists()) {
        echo '<p>'.esc_html__('Acreline is already installed.', 'acreline-installer').' <a href="'.esc_url(acreline_installer_screen_url()).'">'.esc_html__('Back', 'acreline-installer').'</a></p>';

        return;
    }

    require_once ABSPATH.'wp-admin/includes/class-wp-upgrader.php';

    $url = wp_nonce_url(acreline_installer_screen_url(['action' => 'install']), 'acreline-installer-install');

    $skin = new Theme_Installer_Skin([
        'type' => 'upload',
        'title' => __('Installing Acreline', 'acreline-installer'),
        'url' => $url,
        'nonce' => 'acreline-installer-install',
    ]);

    $result = (new Theme_Upgrader($skin))->install(acreline_installer_package_url());

    if (is_wp_error($result) || ! $result) {
        echo '<p>'.esc_html__('If the download keeps failing, your host may block outgoing connections to GitHub. Download acreline-free.zip yourself and upload it with your host\'s File Manager or SFTP into wp-content/themes/, then unzip it there.', 'acreline-installer').'</p>';
    }
}
