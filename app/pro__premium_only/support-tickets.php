<?php

/**
 * Theme Desk on Appearance → Theme Settings → Create a ticket.
 *
 * The desk itself lives in packages/theme-desk, copied from the public
 * repository https://github.com/matthummel-pa/wp-theme-desk
 */

namespace App;

use MattHummel\ThemeDesk\Desk;

require_once get_theme_file_path('packages/theme-desk/bootstrap.php');

add_action('init', function (): void {
    Desk::boot([
        'product' => 'Acreline',
        'prefix' => 'AL',
        'email' => static fn (): string => ks_support_email(),
        'report' => static fn (): string => ks_support_report(),
        'redirect' => static fn (): string => ks_settings_url('ticket'),
        'changelog' => get_theme_file_path('CHANGELOG.md'),
        'screen' => [
            'hook' => 'appearance_page_acreline-settings',
            'param' => 'tab',
            'value' => 'ticket',
        ],
        'categories' => [
            'listings' => __('Listings, agents, or showings', 'acreline'),
        ],
        'priorities' => [
            'urgent' => __('Urgent: my site is down or visitors cannot request a showing', 'acreline'),
        ],
    ]);
}, 0);

function ks_render_support_ticket(): void
{
    Desk::render();
}
