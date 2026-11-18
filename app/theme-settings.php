<?php

/**
 * Acreline Theme Settings — Appearance → Acreline Settings.
 *
 * Polished tabbed admin page for customising display options, labels, and
 * feature toggles. All values are stored as a single serialised option
 * (`acreline_settings`) — no orphaned rows on uninstall.
 */

namespace App;

use App\Support\Catalog;
use App\Support\ColorSchemes;
use App\Support\Compliance;
use App\Support\Identity;

// ─── Option key & defaults ────────────────────────────────────────────────────

define('KS_SETTINGS_OPTION', 'acreline_settings');

/**
 * @return array<string, mixed>
 */
function ks_default_settings(): array
{
    return [
        // ── Labels ──────────────────────────────────────────────────────────
        'label_township' => 'Township',
        'label_listing' => 'Listing',
        'label_agent' => 'Agent',
        'label_beds' => 'Beds',
        'label_baths' => 'Baths',
        'label_sqft' => 'Sq Ft',
        'label_acres' => 'Acres',
        'currency_symbol' => '$',
        // ── Listing cards & grid ─────────────────────────────────────────────
        'listing_grid_cols' => '3',
        'listing_show_price' => '1',
        'listing_show_beds' => '1',
        'listing_show_baths' => '1',
        'listing_show_sqft' => '1',
        'listing_show_acres' => '1',
        'listing_show_status_badge' => '1',
        'listing_show_type_badge' => '1',
        'listing_show_mls' => '1',
        'listing_show_days_on_market' => '1',
        'listing_show_price_per_sqft' => '1',
        'listing_show_open_house' => '1',
        'listing_show_virtual_tour' => '1',
        'listing_show_video_tour' => '1',
        'listing_show_floor_plan' => '1',
        'listing_show_property_details' => '1',
        'listing_show_utilities' => '1',
        'listing_show_hoa' => '1',
        'listing_show_land_section' => '1',
        'listing_show_school_district' => '1',
        'listing_show_flood_zone' => '1',
        'listing_show_green_features' => '1',
        'listing_show_smart_home' => '1',
        // ── Agent features ───────────────────────────────────────────────────
        'agent_show_stats' => '1',
        'agent_show_social' => '1',
        'agent_show_certifications' => '1',
        'agent_show_awards' => '1',
        'agent_show_bio_video' => '1',
        'agent_show_team' => '1',
        'agent_show_calendly' => '1',
        // ── Booking form ─────────────────────────────────────────────────────
        'booking_show_buyer_type' => '1',
        'booking_show_attendees' => '1',
        'booking_show_comm_preference' => '1',
        'booking_show_source' => '1',
        // ── General ──────────────────────────────────────────────────────────
        'show_mortgage_calc' => '1',
        'mortgage_rate_default' => '7.0',
        'show_concept_banner' => '1',
        'ks_hero_ken_burns' => '1',
        'ks_hero_search_tilt' => '1',
        'ks_show_style_switcher' => '1',
        'ks_color_scheme' => ColorSchemes::defaultKey(),
        'ks_accent' => '#1f6b4a',
        'ks_paper' => '#f5f4f1',
        'ks_ink' => '#141210',
        // ── Market snapshot ──────────────────────────────────────────────────
        'market_show_snapshot' => '1',
        'market_median_price' => '$485,000',
        'market_avg_dom' => '28',
        'market_inventory_months' => '1.8',
        'market_yoy_change' => '+4.2%',
        'market_as_of' => 'Q3 2026 · Sample county',
    ];
}

/**
 * Retrieve a setting value, falling back to the default.
 *
 * @param  mixed  $fallback  Extra fallback if not in defaults either.
 */
function ks_setting(string $key, mixed $fallback = ''): mixed
{
    $all = get_option(KS_SETTINGS_OPTION, []);
    if (! is_array($all)) {
        $all = [];
    }
    $defaults = ks_default_settings();

    if (array_key_exists($key, $all)) {
        return $all[$key];
    }

    if ($key === 'ks_hero_ken_burns' || $key === 'ks_hero_search_tilt' || $key === 'ks_show_style_switcher') {
        $fromMod = ks_hero_theme_mod_as_setting($key);
        if ($fromMod !== null) {
            return $fromMod;
        }
    }

    if (in_array($key, ['ks_color_scheme', 'ks_accent', 'ks_paper', 'ks_ink'], true)) {
        $fromMod = ks_color_theme_mod_as_setting($key);
        if ($fromMod !== null) {
            return $fromMod;
        }
    }

    return $defaults[$key] ?? $fallback;
}

/** True unless the setting is explicitly stored as "0". */
function ks_feature_on(string $key): bool
{
    return (string) ks_setting($key) !== '0';
}

/**
 * Front-end display settings consumed by listing cards, agent cards, and booking JS.
 *
 * @return array<string, mixed>
 */
function ks_public_settings(): array
{
    $cols = (string) ks_setting('listing_grid_cols', '3');
    if (! in_array($cols, ['2', '3', '4'], true)) {
        $cols = '3';
    }

    return [
        'listingGridCols' => $cols,
        'listingShowPrice' => ks_feature_on('listing_show_price'),
        'listingShowBeds' => ks_feature_on('listing_show_beds'),
        'listingShowBaths' => ks_feature_on('listing_show_baths'),
        'listingShowSqft' => ks_feature_on('listing_show_sqft'),
        'listingShowAcres' => ks_feature_on('listing_show_acres'),
        'listingShowStatusBadge' => ks_feature_on('listing_show_status_badge'),
        'listingShowTypeBadge' => ks_feature_on('listing_show_type_badge'),
        'listingShowMls' => ks_feature_on('listing_show_mls'),
        'listingShowDom' => ks_feature_on('listing_show_days_on_market'),
        'listingShowPpsf' => ks_feature_on('listing_show_price_per_sqft'),
        'agentShowStats' => ks_feature_on('agent_show_stats'),
        'agentShowSocial' => ks_feature_on('agent_show_social'),
        'agentShowCertifications' => ks_feature_on('agent_show_certifications'),
        'agentShowAwards' => ks_feature_on('agent_show_awards'),
        'agentShowBioVideo' => ks_feature_on('agent_show_bio_video'),
        'agentShowTeam' => ks_feature_on('agent_show_team'),
        'agentShowCalendly' => ks_feature_on('agent_show_calendly'),
        'bookingShowBuyerType' => ks_feature_on('booking_show_buyer_type'),
        'bookingShowAttendees' => ks_feature_on('booking_show_attendees'),
        'bookingShowCommPreference' => ks_feature_on('booking_show_comm_preference'),
        'bookingShowSource' => ks_feature_on('booking_show_source'),
        'showMortgageCalc' => ks_feature_on('show_mortgage_calc'),
        'mortgageRateDefault' => (string) ks_setting('mortgage_rate_default', '7.0'),
        'labelBeds' => (string) ks_setting('label_beds', __('Beds', 'acreline')),
        'labelBaths' => (string) ks_setting('label_baths', __('Baths', 'acreline')),
        'labelSqft' => (string) ks_setting('label_sqft', __('Sq Ft', 'acreline')),
        'labelAcres' => (string) ks_setting('label_acres', __('Acres', 'acreline')),
        'labelTownship' => (string) ks_setting('label_township', __('Township', 'acreline')),
        'currencySymbol' => (string) ks_setting('currency_symbol', '$'),
    ];
}

/**
 * Optional showing-form fields gated by Acreline Settings → Bookings.
 *
 * @param  string  $idPrefix  Element id prefix (`show` on the Blade form, `sf` on the block form).
 */
function ks_booking_extra_fields_html(string $idPrefix = 'show'): string
{
    $idPrefix = preg_replace('/[^a-z]/', '', strtolower($idPrefix)) ?: 'show';
    $fields = [];

    if (ks_feature_on('booking_show_buyer_type')) {
        $fields[] = [
            'id' => $idPrefix.'BuyerType',
            'name' => 'buyer_type',
            'label' => __('Financing / buyer status', 'acreline'),
            'type' => 'select',
            'options' => Catalog::BUYER_TYPES,
        ];
    }
    if (ks_feature_on('booking_show_attendees')) {
        $fields[] = [
            'id' => $idPrefix.'Attendees',
            'name' => 'attendees',
            'label' => __('Number of attendees', 'acreline'),
            'type' => 'number',
        ];
    }
    if (ks_feature_on('booking_show_comm_preference')) {
        $fields[] = [
            'id' => $idPrefix.'CommPref',
            'name' => 'comm_preference',
            'label' => __('Preferred contact method', 'acreline'),
            'type' => 'select',
            'options' => Catalog::COMM_PREFERENCES,
        ];
    }
    if (ks_feature_on('booking_show_source')) {
        $fields[] = [
            'id' => $idPrefix.'Source',
            'name' => 'source',
            'label' => __('How did you hear about this listing?', 'acreline'),
            'type' => 'select',
            'options' => Catalog::LEAD_SOURCES,
        ];
    }

    if ($fields === []) {
        return '';
    }

    ob_start();
    foreach ($fields as $field) {
        echo '<div class="field">';
        echo '<label for="'.esc_attr($field['id']).'">'.esc_html($field['label']).'</label>';
        if ($field['type'] === 'number') {
            echo '<input id="'.esc_attr($field['id']).'" name="'.esc_attr($field['name']).'" type="number" inputmode="numeric" min="1" max="12" value="1" autocomplete="off">';
        } else {
            echo '<select id="'.esc_attr($field['id']).'" name="'.esc_attr($field['name']).'">';
            foreach ($field['options'] as $value => $label) {
                $optionLabel = $value === '' ? __('Select…', 'acreline') : $label;
                echo '<option value="'.esc_attr((string) $value).'">'.esc_html($optionLabel).'</option>';
            }
            echo '</select>';
        }
        echo '</div>';
    }

    return (string) ob_get_clean();
}

/**
 * Keys rendered (and therefore posted) on each Acreline Settings tab.
 *
 * @return array<string, list<string>>
 */
function ks_settings_tab_keys(): array
{
    return [
        'listings' => [
            'listing_grid_cols',
            'listing_show_price',
            'listing_show_beds',
            'listing_show_baths',
            'listing_show_sqft',
            'listing_show_acres',
            'listing_show_status_badge',
            'listing_show_type_badge',
            'listing_show_mls',
            'listing_show_days_on_market',
            'listing_show_price_per_sqft',
            'listing_show_open_house',
            'listing_show_virtual_tour',
            'listing_show_video_tour',
            'listing_show_floor_plan',
            'listing_show_property_details',
            'listing_show_utilities',
            'listing_show_hoa',
            'listing_show_land_section',
            'listing_show_school_district',
            'listing_show_flood_zone',
            'listing_show_green_features',
            'listing_show_smart_home',
        ],
        'agents' => [
            'agent_show_stats',
            'agent_show_social',
            'agent_show_certifications',
            'agent_show_awards',
            'agent_show_bio_video',
            'agent_show_team',
            'agent_show_calendly',
        ],
        'bookings' => [
            'booking_show_buyer_type',
            'booking_show_attendees',
            'booking_show_comm_preference',
            'booking_show_source',
        ],
        'market' => [
            'market_show_snapshot',
            'market_median_price',
            'market_avg_dom',
            'market_inventory_months',
            'market_yoy_change',
            'market_as_of',
        ],
        'labels' => [
            'label_township',
            'label_listing',
            'label_agent',
            'label_beds',
            'label_baths',
            'label_sqft',
            'label_acres',
            'currency_symbol',
        ],
        'general' => [
            'show_mortgage_calc',
            'mortgage_rate_default',
            'show_concept_banner',
            'ks_hero_ken_burns',
            'ks_hero_search_tilt',
            'ks_show_style_switcher',
            'ks_color_scheme',
            'ks_accent',
            'ks_paper',
            'ks_ink',
        ],
    ];
}

/**
 * Theme_mod stored by Customizer, mapped to the settings '1'/'0' string.
 * Null when that theme_mod has never been saved (so defaults still apply).
 */
function ks_hero_theme_mod_as_setting(string $key): ?string
{
    $mods = get_theme_mods();
    if (! is_array($mods) || ! array_key_exists($key, $mods)) {
        return null;
    }

    return ks_hero_value_on($mods[$key]) ? '1' : '0';
}

function ks_color_theme_mod_as_setting(string $key): ?string
{
    $mods = get_theme_mods();
    if (! is_array($mods) || ! array_key_exists($key, $mods)) {
        return null;
    }

    $raw = $mods[$key];
    if ($key === 'ks_color_scheme') {
        return ColorSchemes::sanitizeKey((string) $raw);
    }

    $hex = sanitize_hex_color((string) $raw);

    return $hex ?: null;
}

function ks_hero_value_on(mixed $value): bool
{
    return $value === true
        || $value === 1
        || $value === '1'
        || $value === 'true'
        || $value === 'on'
        || $value === 'yes';
}

/**
 * @param  array<string, mixed>  $settings
 */
function ks_sync_hero_theme_mods(array $settings): void
{
    set_theme_mod('ks_hero_ken_burns', (string) ($settings['ks_hero_ken_burns'] ?? '1') !== '0');
    set_theme_mod('ks_hero_search_tilt', (string) ($settings['ks_hero_search_tilt'] ?? '1') !== '0');
}

/**
 * @param  array<string, mixed>  $settings
 */
function ks_sync_color_theme_mods(array $settings): void
{
    $key = ColorSchemes::sanitizeKey((string) ($settings['ks_color_scheme'] ?? ColorSchemes::defaultKey()));
    $scheme = ColorSchemes::all()[$key];
    set_theme_mod('ks_color_scheme', $key);
    set_theme_mod('ks_accent', sanitize_hex_color((string) ($settings['ks_accent'] ?? '')) ?: $scheme['accent']);
    set_theme_mod('ks_paper', sanitize_hex_color((string) ($settings['ks_paper'] ?? '')) ?: $scheme['paper']);
    set_theme_mod('ks_ink', sanitize_hex_color((string) ($settings['ks_ink'] ?? '')) ?: $scheme['ink']);
    set_theme_mod('ks_show_style_switcher', (string) ($settings['ks_show_style_switcher'] ?? '1') !== '0');
}

function ks_sync_hero_settings_from_theme_mods(): void
{
    $all = get_option(KS_SETTINGS_OPTION, []);
    if (! is_array($all)) {
        $all = [];
    }
    $all['ks_hero_ken_burns'] = ks_hero_value_on(get_theme_mod('ks_hero_ken_burns', true)) ? '1' : '0';
    $all['ks_hero_search_tilt'] = ks_hero_value_on(get_theme_mod('ks_hero_search_tilt', true)) ? '1' : '0';
    $all['ks_show_style_switcher'] = ks_hero_value_on(get_theme_mod('ks_show_style_switcher', true)) ? '1' : '0';
    $all['ks_color_scheme'] = ColorSchemes::currentKey();
    $all['ks_accent'] = Identity::accent();
    $all['ks_paper'] = Identity::paper();
    $all['ks_ink'] = Identity::ink();
    update_option(KS_SETTINGS_OPTION, $all);
}

// ─── Menu registration ────────────────────────────────────────────────────────

add_action('admin_menu', function () {
    add_theme_page(
        __('Theme Settings', 'acreline'),
        __('Theme Settings', 'acreline'),
        'manage_options',
        'acreline-settings',
        __NAMESPACE__.'\\render_settings_page'
    );
});

add_filter('admin_body_class', function (string $classes): string {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && $screen->id === 'appearance_page_acreline-settings') {
        $classes .= ' cobble-admin-page';
    }

    return $classes;
});

// ─── Inline CSS + JS for settings page ───────────────────────────────────────

add_action('admin_enqueue_scripts', function (string $hook) {
    if ($hook !== 'appearance_page_acreline-settings') {
        return;
    }
    wp_add_inline_style('wp-admin', ks_settings_css());
    wp_add_inline_script('jquery', ks_settings_js());
});

// ─── Save handler ─────────────────────────────────────────────────────────────

add_action('admin_post_ks_save_settings', function () {
    if (! current_user_can('manage_options')) {
        wp_die(esc_html__('Permission denied.', 'acreline'));
    }
    check_admin_referer('ks_settings_save');

    $raw = isset($_POST['ks']) && is_array($_POST['ks'])
        ? wp_unslash($_POST['ks']) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is sanitized by type in the loop below.
        : [];
    $defaults = ks_default_settings();
    $existing = get_option(KS_SETTINGS_OPTION, []);
    if (! is_array($existing)) {
        $existing = [];
    }
    $tab = isset($_POST['ks_active_tab']) ? sanitize_key(wp_unslash((string) $_POST['ks_active_tab'])) : 'general';
    $tabKeys = ks_settings_tab_keys()[$tab] ?? [];
    $clean = [];

    foreach ($defaults as $key => $default) {
        $posted = $raw[$key] ?? null;
        if (is_null($posted)) {
            // Unchecked checkboxes on this tab are missing from POST → off.
            // Keys on other tabs are not in the form — keep the saved value.
            if (in_array($key, $tabKeys, true)) {
                $clean[$key] = '0';
            } else {
                $clean[$key] = $existing[$key] ?? $default;
            }

            continue;
        }
        if (str_contains($key, 'url') || str_starts_with($key, 'social_')) {
            $clean[$key] = esc_url_raw((string) $posted);
        } elseif (str_starts_with($key, 'label_') || str_starts_with($key, 'currency_') || str_starts_with($key, 'market_')) {
            $clean[$key] = sanitize_text_field((string) $posted);
        } elseif (str_starts_with($key, 'mortgage_rate')) {
            $clean[$key] = (string) round((float) $posted, 2);
        } elseif ($key === 'listing_grid_cols') {
            $clean[$key] = in_array((string) $posted, ['2', '3', '4'], true) ? (string) $posted : '3';
        } elseif ($key === 'ks_color_scheme') {
            $clean[$key] = ColorSchemes::sanitizeKey($posted);
        } elseif (in_array($key, ['ks_accent', 'ks_paper', 'ks_ink'], true)) {
            $clean[$key] = sanitize_hex_color((string) $posted) ?: (string) $default;
        } else {
            $clean[$key] = sanitize_text_field((string) $posted);
        }
    }

    update_option(KS_SETTINGS_OPTION, $clean);
    if (in_array($tab, ['general', 'labels'], true)) {
        $done = get_option('acreline_setup_done', []);
        $done = is_array($done) ? $done : [];
        if (! in_array($tab, $done, true)) {
            $done[] = $tab;
            update_option('acreline_setup_done', $done);
        }
    }
    ks_sync_hero_theme_mods($clean);
    if ($tab === 'general') {
        ks_sync_color_theme_mods($clean);
    }
    if ($tab === 'compliance') {
        $modRaw = isset($_POST['ks_mod']) && is_array($_POST['ks_mod'])
            ? wp_unslash($_POST['ks_mod']) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Compliance::saveFromPost sanitizes each key.
            : [];
        Compliance::saveFromPost($modRaw);
    }

    wp_safe_redirect(add_query_arg([
        'page' => 'acreline-settings',
        'ks_saved' => '1',
        'tab' => $tab,
    ], admin_url('themes.php')));
    exit;
});

add_action('customize_save_after', function () {
    ks_sync_hero_settings_from_theme_mods();
});

// ─── Render ───────────────────────────────────────────────────────────────────

/**
 * Tabs, in Cobble's two groups. Support sits under those groups and is not a setup step.
 *
 * @return array<string, array{0: string, 1: array<string, string>}>
 */
function ks_settings_groups(): array
{
    return [
        'setup' => [
            __('Set up your site', 'acreline'),
            [
                'setup' => __('Office setup', 'acreline'),
                'general' => __('General', 'acreline'),
                'labels' => __('Labels', 'acreline'),
            ],
        ],
        'features' => [
            __('Features', 'acreline'),
            [
                'listings' => __('Listings', 'acreline'),
                'agents' => __('Agents', 'acreline'),
                'bookings' => __('Bookings', 'acreline'),
                'market' => __('Market', 'acreline'),
                'compliance' => __('Compliance', 'acreline'),
            ],
        ],
    ];
}

/**
 * @return list<string>
 */
function ks_setup_done(): array
{
    $done = get_option('acreline_setup_done', []);
    $done = is_array($done) ? array_values(array_intersect($done, ['general', 'labels'])) : [];
    if (ks_wizard_is_complete()) {
        $done[] = 'setup';
    }

    return $done;
}

function ks_settings_url(string $tab = ''): string
{
    $url = admin_url('themes.php?page=acreline-settings');

    return $tab === '' ? $url : add_query_arg('tab', $tab, $url);
}

function ks_settings_crest(): string
{
    $name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $mono = $name !== '' ? mb_strtoupper(mb_substr($name, 0, 1)) : 'A';

    return '<svg class="cobble-crest" viewBox="0 0 80 80" width="52" height="52" aria-hidden="true" focusable="false">'
        .'<circle cx="40" cy="40" r="38" fill="none" stroke="currentColor" stroke-width="1.5"/>'
        .'<circle cx="40" cy="40" r="32" fill="none" stroke="currentColor" stroke-width=".75" stroke-dasharray="2 3"/>'
        .'<text x="40" y="51" text-anchor="middle" font-size="32" fill="currentColor" class="cobble-crest-m">'.esc_html($mono).'</text>'
        .'</svg>';
}

/**
 * @param  array<string, string>  $labels
 */
function ks_render_settings_nav(string $activeTab, array $labels, string $topic = ''): void
{
    $done = ks_setup_done();
    $total = 3;
    $supportOpen = in_array($activeTab, ['support', 'ticket'], true);
    $finished = count($done);
    ?>
    <nav class="cobble-nav" aria-label="<?php esc_attr_e('Theme settings', 'acreline'); ?>">
      <div class="cobble-nav-progress">
        <p class="cobble-nav-progress-text" id="acreline-nav-progress-text">
          <?php
            echo esc_html(sprintf(
                /* translators: 1: steps finished, 2: number of steps. */
                __('%1$d of %2$d setup steps done', 'acreline'),
                $finished,
                $total
            ));
    ?>
        </p>
        <progress class="cobble-meter" max="<?php echo esc_attr((string) $total); ?>" value="<?php echo esc_attr((string) $finished); ?>" aria-labelledby="acreline-nav-progress-text"></progress>
      </div>
      <?php foreach (ks_settings_groups() as $groupKey => $group) { ?>
        <?php
        [$groupLabel, $steps] = $group;
          $open = array_key_exists($activeTab, $steps);
          $n = 0;
          ?>
        <details class="cobble-nav-group" id="acreline-nav-<?php echo esc_attr($groupKey); ?>"<?php echo $open ? ' open' : ''; ?>>
          <summary>
            <span class="cobble-nav-group-title"><?php echo esc_html($groupLabel); ?></span>
            <?php if ($open) { ?>
              <span class="cobble-nav-here"><span class="screen-reader-text"><?php esc_html_e('Open now:', 'acreline'); ?> </span><?php echo esc_html($labels[$activeTab]); ?></span>
            <?php } ?>
          </summary>
          <ol class="cobble-nav-steps" role="list">
            <?php foreach ($steps as $key => $label) { ?>
              <?php
                $n++;
                $isStep = $groupKey === 'setup';
                $isDone = $isStep && in_array($key, $done, true);
                $mark = $isDone ? '&#10003;' : ($isStep ? esc_html((string) $n) : '&#8226;');
                ?>
              <li class="<?php echo esc_attr(trim(($isDone ? 'is-done ' : '').($key === $activeTab ? 'is-current' : ''))); ?>">
                <a href="<?php echo esc_url(ks_settings_url($key)); ?>"<?php echo $key === $activeTab ? ' aria-current="step"' : ''; ?>>
                  <span class="cobble-nav-num" aria-hidden="true"><?php echo $mark; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed entity or an escaped number.?></span>
                  <span class="cobble-nav-label"><?php echo esc_html($label); ?></span>
                  <?php if ($isDone) { ?>
                    <span class="screen-reader-text"><?php esc_html_e('(done)', 'acreline'); ?></span>
                  <?php } ?>
                </a>
              </li>
            <?php } ?>
          </ol>
        </details>
      <?php } ?>
      <details class="cobble-nav-group" id="acreline-nav-help"<?php echo $supportOpen ? ' open' : ''; ?>>
        <summary>
          <span class="cobble-nav-group-title"><?php esc_html_e('Support', 'acreline'); ?></span>
          <?php if ($supportOpen) { ?>
            <?php
              $here = __('Overview', 'acreline');
              if ($activeTab === 'ticket') {
                  $here = __('Create a ticket', 'acreline');
              } elseif ($topic !== '') {
                  $savedTopics = ks_docs_saved_topics();
                  $here = (string) ($savedTopics[$topic]['title'] ?? __('Guide', 'acreline'));
              }
              ?>
            <span class="cobble-nav-here"><span class="screen-reader-text"><?php esc_html_e('Open now:', 'acreline'); ?> </span><?php echo esc_html($here); ?></span>
          <?php } ?>
        </summary>
        <?php ks_render_support_topics($activeTab === 'support' ? $topic : '', $activeTab === 'support', $activeTab); ?>
      </details>
    </nav>
    <?php
}

function render_settings_page(): void
{
    if (! current_user_can('manage_options')) {
        return;
    }

    // phpcs:disable WordPress.Security.NonceVerification.Recommended -- tab and saved flag are navigation, not a form submit.
    $saved = isset($_GET['ks_saved']);
    $activeTab = sanitize_key(wp_unslash((string) ($_GET['tab'] ?? 'general')));
    // phpcs:enable WordPress.Security.NonceVerification.Recommended
    $labels = [];
    foreach (ks_settings_groups() as $group) {
        $labels += $group[1];
    }
    $labels['support'] = __('Support', 'acreline');
    $labels['ticket'] = __('Create a ticket', 'acreline');
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which guide is open.
    $topic = ($activeTab === 'support' && isset($_GET['topic'])) ? sanitize_key(wp_unslash((string) $_GET['topic'])) : '';
    if (! array_key_exists($activeTab, $labels)) {
        $activeTab = 'general';
        $topic = '';
    }

    $scheme = ColorSchemes::all()[ColorSchemes::currentKey()];
    $style = sprintf(
        '--acre-accent:%1$s;--acre-paper:%2$s;--acre-ink:%3$s;--cobble-ink:%3$s;--cobble-ink-2:%3$s;--cobble-cream:%2$s;--cobble-muted:color-mix(in srgb, %2$s 70%%, %3$s);--cobble-gold:%1$s;--cobble-gold-dark:color-mix(in srgb, %1$s 72%%, #000);--cobble-paper:%2$s;--cobble-line:color-mix(in srgb, %3$s 14%%, %2$s);--cobble-display:Georgia,"Iowan Old Style",Palatino,serif;',
        $scheme['accent'],
        $scheme['paper'],
        $scheme['ink']
    );
    ?>
    <div class="wrap cobble-admin" style="<?php echo esc_attr($style); ?>">
      <header class="cobble-hero">
        <div class="cobble-hero-brand">
          <?php echo ks_settings_crest(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG is built here; the monogram is escaped.?>
          <div>
            <p class="cobble-hero-kicker"><?php esc_html_e('Acreline', 'acreline'); ?></p>
            <h1 class="cobble-hero-title"><?php esc_html_e('Theme Settings', 'acreline'); ?></h1>
            <p class="cobble-hero-intro"><?php esc_html_e('Set up the office, turn listing and showing sections on or off, and open support from this page. You can change any of this later. Nothing already published is deleted.', 'acreline'); ?></p>
          </div>
        </div>
      </header>
      <hr class="wp-header-end">

      <?php if ($saved) { ?>
      <div class="notice notice-success inline" id="ksSavedToast" role="status"><p><?php esc_html_e('Saved.', 'acreline'); ?></p></div>
      <?php } ?>
      <?php
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a redirect flag, not a form submit.
        $notice = isset($_GET['ks_notice']) ? sanitize_key(wp_unslash((string) $_GET['ks_notice'])) : '';
    $noticeText = [
        'docs-refreshed' => __('Guides updated.', 'acreline'),
        'docs-failed' => __('The documentation site could not be reached. Showing the last saved copy.', 'acreline'),
        'mail-sent' => __('Test email sent. Check your inbox.', 'acreline'),
        'mail-failed' => __('The test email could not be sent. Install an SMTP plugin and try again.', 'acreline'),
        'ticket-sent' => __('Ticket sent. Replies go to your WordPress email.', 'acreline'),
        'ticket-failed' => __('The ticket could not be sent. Email support directly, or install an SMTP plugin.', 'acreline'),
        'ticket-invalid' => __('Add a subject and a message before sending.', 'acreline'),
        'ticket-wait' => __('A ticket was just sent. Wait a minute before sending another.', 'acreline'),
    ];
    if (isset($noticeText[$notice])) {
        $noticeClass = in_array($notice, ['docs-failed', 'mail-failed', 'ticket-failed', 'ticket-invalid'], true) ? 'notice-warning' : 'notice-success';
        echo '<div class="notice '.esc_attr($noticeClass).' inline" role="status"><p>'.esc_html($noticeText[$notice]).'</p></div>';
    }
    ?>

      <div class="cobble-shell">
      <?php ks_render_settings_nav($activeTab, $labels, $topic); ?>
      <div class="cobble-main">

      <?php if ($activeTab === 'setup') { ?>
        <section class="cobble-card cobble-setup">
          <?php ks_render_setup_wizard(true); ?>
        </section>
      <?php } elseif ($activeTab === 'ticket') { ?>
        <?php ks_render_support_ticket(); ?>
      <?php } elseif ($activeTab === 'support') { ?>
        <?php ks_render_support_tab($topic); ?>
      <?php } else { ?>

      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="ks-form" id="ksSettingsForm">
        <?php wp_nonce_field('ks_settings_save'); ?>
        <input type="hidden" name="action" value="ks_save_settings">
        <input type="hidden" name="ks_active_tab" value="<?php echo esc_attr($activeTab); ?>">
        <section class="cobble-card">

        <!-- ── LISTINGS ── -->
        <?php if ($activeTab === 'listings') { ?>
        <div class="ks-panels">

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">📋</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Card & grid', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Core fields shown on listing cards and the grid page.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-toggles">
              <?php
              ks_sel('listing_grid_cols', __('Grid columns', 'acreline'), ['2' => '2', '3' => '3', '4' => '4'], __('Default columns on the listings page.', 'acreline'));
            ?>
              <div class="ks-toggles-grid">
                <?php
                ks_tog('listing_show_price', __('List price', 'acreline'));
            ks_tog('listing_show_beds', __('Beds', 'acreline'));
            ks_tog('listing_show_baths', __('Baths', 'acreline'));
            ks_tog('listing_show_sqft', __('Sq ft', 'acreline'));
            ks_tog('listing_show_acres', __('Acres', 'acreline'));
            ks_tog('listing_show_status_badge', __('Status badge', 'acreline'));
            ks_tog('listing_show_type_badge', __('Type badge', 'acreline'));
            ks_tog('listing_show_mls', __('MLS number', 'acreline'));
            ks_tog('listing_show_days_on_market', __('Days on market', 'acreline'));
            ks_tog('listing_show_price_per_sqft', __('Price / sq ft', 'acreline'));
            ?>
              </div>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🏠</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Detail page sections', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Toggle each section on the single listing page.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-toggles-grid">
              <?php
            ks_tog('listing_show_open_house', __('Open house banner', 'acreline'));
            ks_tog('listing_show_virtual_tour', __('Virtual tour button', 'acreline'));
            ks_tog('listing_show_video_tour', __('Video / drone tour', 'acreline'));
            ks_tog('listing_show_floor_plan', __('Floor plan image', 'acreline'));
            ks_tog('listing_show_property_details', __('Property details panel', 'acreline'));
            ks_tog('listing_show_utilities', __('Utilities panel', 'acreline'));
            ks_tog('listing_show_hoa', __('HOA / dues info', 'acreline'));
            ks_tog('listing_show_land_section', __('Land & farm details', 'acreline'));
            ks_tog('listing_show_school_district', __('School district', 'acreline'));
            ks_tog('listing_show_flood_zone', __('Flood zone', 'acreline'));
            ks_tog('listing_show_green_features', __('Green / eco features', 'acreline'));
            ks_tog('listing_show_smart_home', __('Smart home features', 'acreline'));
            ?>
            </div>
          </div>

        </div>
        <?php } ?>

        <!-- ── AGENTS ── -->
        <?php if ($activeTab === 'agents') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">👤</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Agent profile sections', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Control which sections appear on individual agent pages.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-toggles-grid">
              <?php
              ks_tog('agent_show_stats', __('Performance stats (homes sold, volume, DOM)', 'acreline'));
            ks_tog('agent_show_social', __('Social media links', 'acreline'));
            ks_tog('agent_show_certifications', __('Certifications & designations', 'acreline'));
            ks_tog('agent_show_awards', __('Awards & recognition', 'acreline'));
            ks_tog('agent_show_bio_video', __('Intro video link', 'acreline'));
            ks_tog('agent_show_team', __('Team name', 'acreline'));
            ks_tog('agent_show_calendly', __('Booking / calendar button', 'acreline'));
            ?>
            </div>
          </div>
        </div>
        <?php } ?>

        <!-- ── BOOKINGS ── -->
        <?php if ($activeTab === 'bookings') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">📅</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Showing request form', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Choose which optional fields appear on the public booking form.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-toggles-grid">
              <?php
              ks_tog('booking_show_buyer_type', __('Ask financing / buyer status', 'acreline'));
            ks_tog('booking_show_attendees', __('Ask number of attendees', 'acreline'));
            ks_tog('booking_show_comm_preference', __('Ask preferred contact method', 'acreline'));
            ks_tog('booking_show_source', __('Ask how they heard about the listing', 'acreline'));
            ?>
            </div>
          </div>
        </div>
        <?php } ?>

        <!-- ── COMPLIANCE ── -->
        <?php if ($activeTab === 'compliance') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">⚖️</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Website compliance tools', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Not legal advice. Rules vary by state and MLS — check your real estate commission and counsel. Same fields as Customize → Compliance. Empty fields stay hidden on the site.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <div class="ks-field-row">
                <div class="ks-field"><?php ks_mod_txt('ks_brokerage_legal_name', __('Brokerage legal name', 'acreline'), __('Exact licensed name', 'acreline')); ?></div>
                <div class="ks-field"><?php ks_mod_txt('ks_license_jurisdiction', __('License jurisdiction', 'acreline'), __('e.g. Pennsylvania Real Estate Commission', 'acreline')); ?></div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field"><?php ks_mod_txt('ks_license_number', __('License number (optional)', 'acreline'), ''); ?></div>
                <div class="ks-field"><?php ks_mod_txt('ks_broker_license', __('Broker license (optional)', 'acreline'), ''); ?></div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field"><?php ks_mod_txt('ks_office_city', __('Office city', 'acreline'), ''); ?></div>
                <div class="ks-field"><?php ks_mod_txt('ks_office_state', __('Office state', 'acreline'), ''); ?></div>
              </div>
              <?php
                ks_mod_tog('ks_show_license_footer', __('Show brokerage ID in the footer', 'acreline'));
            ks_mod_tog('ks_show_license_header', __('Show brokerage ID in the header / top bar', 'acreline'));
            ?>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🏠</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Fair Housing', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('A statement and optional house mark. The Equal Housing logo is industry best practice — not federally mandatory. Avoid discriminatory preference in listing copy and photos.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <?php
            ks_mod_tog('ks_eho_enable', __('Show Equal Housing Opportunity statement', 'acreline'));
            ks_mod_tog('ks_eho_show_logo', __('Show Equal Housing house mark', 'acreline'));
            ks_mod_area('ks_eho_statement', __('Custom statement (optional)', 'acreline'), __('Leave empty for the built-in Equal Housing Opportunity paragraph.', 'acreline'));
            ?>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">📋</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('MLS / IDX slots', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Empty until you paste your board’s exact disclaimer. This theme is featured-listings-first and does not claim IDX compliance for every MLS.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <?php
            ks_mod_tog('ks_idx_enable', __('Show disclaimer slots on listing cards and singles', 'acreline'));
            ks_mod_tog('ks_idx_attribution', __('Show listing-office attribution when filled', 'acreline'));
            ks_mod_area('ks_idx_disclaimer', __('MLS / IDX disclaimer (verbatim)', 'acreline'), __('Paste your board’s exact text.', 'acreline'));
            ks_mod_txt('ks_idx_copyright', __('Copyright line', 'acreline'), '');
            ks_mod_url('ks_idx_logo_url', __('IDX / MLS logo URL', 'acreline'), 'https://');
            ?>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🔒</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Privacy, terms, and form consent', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Footer links only — write policy pages yourself. Showing/contact forms can require an unchecked consent checkbox. Consult counsel before autodialed or text marketing.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <div class="ks-field-row">
                <div class="ks-field"><?php ks_mod_url('ks_privacy_url', __('Privacy Policy URL', 'acreline'), 'https://'); ?></div>
                <div class="ks-field"><?php ks_mod_url('ks_terms_url', __('Terms of Use URL (optional)', 'acreline'), 'https://'); ?></div>
              </div>
              <?php
            ks_mod_tog('ks_consent_enable', __('Require consent checkbox on showing and contact forms', 'acreline'));
            ks_mod_area('ks_consent_disclosure', __('Consent disclosure', 'acreline'), __('Use {brokerage} for the licensed name. Leave empty for the built-in wording.', 'acreline'));
            ks_mod_area('ks_consent_sms', __('Optional SMS / call language', 'acreline'), __('Extra sentence under the checkbox.', 'acreline'));
            ?>
            </div>
          </div>
        </div>
        <?php } ?>

        <!-- ── MARKET ── -->
        <?php if ($activeTab === 'market') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">📊</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Market snapshot stats', 'acreline'); ?></h2>
                <p class="ks-card-desc">
                  <?php esc_html_e('Enter your current market data. Display anywhere with the shortcode:', 'acreline'); ?>
                  <code class="ks-code">[acreline_market_snapshot]</code>
                </p>
              </div>
            </div>
            <div class="ks-fields">
              <?php ks_tog('market_show_snapshot', __('Enable market snapshot widget', 'acreline')); ?>
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('market_median_price', __('Median sale price', 'acreline'), '$485,000'); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('market_avg_dom', __('Avg. days on market', 'acreline'), '28'); ?>
                </div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('market_inventory_months', __('Months of inventory', 'acreline'), '1.8'); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('market_yoy_change', __('Year-over-year price change', 'acreline'), '+4.2%'); ?>
                </div>
              </div>
              <?php ks_txt('market_as_of', __('Stats as of', 'acreline'), __('Q3 2026 · Sample county', 'acreline')); ?>
            </div>

            <?php
            /* Live preview */
            $mp = ks_setting('market_median_price');
            $dom = ks_setting('market_avg_dom');
            $inv = ks_setting('market_inventory_months');
            $yoy = ks_setting('market_yoy_change');
            $ao = ks_setting('market_as_of');
            if ($mp || $dom || $inv || $yoy) { ?>
            <div class="ks-market-preview">
              <p class="ks-preview-label"><?php esc_html_e('Preview', 'acreline'); ?></p>
              <div class="ks-preview-band">
                <?php if ($mp) {
                    echo '<div class="ks-prev-stat"><strong>'.esc_html($mp).'</strong><span>'.esc_html__('Median price', 'acreline').'</span></div>';
                } ?>
                <?php if ($dom) {
                    echo '<div class="ks-prev-stat"><strong>'.esc_html($dom).'<small>d</small></strong><span>'.esc_html__('Avg. DOM', 'acreline').'</span></div>';
                } ?>
                <?php if ($inv) {
                    echo '<div class="ks-prev-stat"><strong>'.esc_html($inv).'<small>mo</small></strong><span>'.esc_html__('Inventory', 'acreline').'</span></div>';
                } ?>
                <?php if ($yoy) {
                    echo '<div class="ks-prev-stat"><strong>'.esc_html($yoy).'</strong><span>'.esc_html__('YoY', 'acreline').'</span></div>';
                } ?>
                <?php if ($ao) {
                    echo '<p class="ks-prev-asof">'.esc_html__('As of', 'acreline').' '.esc_html($ao).'</p>';
                } ?>
              </div>
            </div>
            <?php } ?>

          </div>
        </div>
        <?php } ?>

        <!-- ── LABELS ── -->
        <?php if ($activeTab === 'labels') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">✏️</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Rename labels', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Changes apply sitewide — on listing cards, detail pages, and admin columns.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('label_township', __('Township / area', 'acreline'), __('Township', 'acreline')); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('label_listing', __('Listing', 'acreline'), __('Listing', 'acreline')); ?>
                </div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('label_agent', __('Agent', 'acreline'), __('Agent', 'acreline')); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('currency_symbol', __('Currency symbol', 'acreline'), '$'); ?>
                </div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('label_beds', __('Beds label', 'acreline'), __('Beds', 'acreline')); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('label_baths', __('Baths label', 'acreline'), __('Baths', 'acreline')); ?>
                </div>
              </div>
              <div class="ks-field-row">
                <div class="ks-field">
                  <?php ks_txt('label_sqft', __('Sq Ft label', 'acreline'), __('Sq Ft', 'acreline')); ?>
                </div>
                <div class="ks-field">
                  <?php ks_txt('label_acres', __('Acres label', 'acreline'), __('Acres', 'acreline')); ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>

        <!-- ── GENERAL ── -->
        <?php if ($activeTab === 'general') { ?>
        <div class="ks-panels">
          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🎨</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Color style', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Same styles as Customize → Colors. Pick a named style, then tweak accent, paper, or ink. Saving here updates the public site.', 'acreline'); ?></p>
              </div>
            </div>
            <?php ks_render_color_scheme_fields(); ?>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🎬</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Homepage hero', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Motion on the homepage hero photo and listing search. Same options as Customize → Header — saving here keeps both in sync.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <?php
                ks_tog('ks_hero_ken_burns', __('Animate homepage hero image (Ken Burns)', 'acreline'));
            ks_tog('ks_hero_search_tilt', __('Tilt listing search on mobile', 'acreline'));
            ?>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🧮</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Mortgage calculator', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('Built-in calculator on listing detail pages and the listing popup modal.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <?php ks_tog('show_mortgage_calc', __('Show mortgage calculator', 'acreline')); ?>
              <div class="ks-field" style="max-width:200px">
                <?php ks_txt('mortgage_rate_default', __('Default rate (%)', 'acreline'), '7.0'); ?>
              </div>
            </div>
          </div>

          <div class="ks-card">
            <div class="ks-card-head">
              <span class="ks-card-icon" aria-hidden="true">🏷️</span>
              <div>
                <h2 class="ks-card-title"><?php esc_html_e('Concept demo', 'acreline'); ?></h2>
                <p class="ks-card-desc"><?php esc_html_e('The sitewide "concept demo · fiction only" disclaimer banner. Remove once you replace sample data with real listings.', 'acreline'); ?></p>
              </div>
            </div>
            <div class="ks-fields">
              <?php ks_tog('show_concept_banner', __('Show disclaimer banner', 'acreline')); ?>
            </div>
          </div>
        </div>
        <?php } ?>

        <p class="cobble-actions">
          <span class="ks-save-status" id="ksSaveStatus"></span>
          <button type="submit" class="button button-primary">
            <?php esc_html_e('Save', 'acreline'); ?>
          </button>
        </p>
        </section>
      </form>
      <?php } ?>
      </div>
      </div>
    </div>
    <?php
}

// ─── Inline CSS ───────────────────────────────────────────────────────────────

function ks_settings_css(): string
{
    return '
/* Theme Settings uses Cobble’s shell. Colors come from the active Acreline palette. */
.cobble-admin { --cobble-display: Georgia, "Iowan Old Style", Palatino, serif; }
.cobble-hero {
  display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between;
  gap: 18px 32px; margin: 16px 0 20px; padding: 26px 30px 22px;
  color: var(--cobble-cream);
  background:
    radial-gradient(120% 140% at 0% 0%, color-mix(in srgb, var(--acre-accent) 28%, transparent), transparent 55%),
    linear-gradient(180deg, var(--cobble-ink-2), var(--cobble-ink));
  border-radius: 10px; border-bottom: 3px solid var(--acre-accent);
  box-shadow: 0 10px 30px -18px rgba(20, 18, 16, 0.7);
}
.cobble-hero-brand { display: flex; align-items: center; gap: 18px; }
.cobble-crest { flex: none; color: var(--acre-accent); }
.cobble-crest-m { font-family: var(--cobble-display); }
.cobble-hero-kicker {
  margin: 0 0 4px; font-size: 11px; font-weight: 600; letter-spacing: 0.22em;
  text-transform: uppercase; color: var(--acre-accent);
}
.cobble-admin .cobble-hero-title {
  margin: 0; padding: 0; font-family: var(--cobble-display); font-size: 30px; font-weight: 400;
  line-height: 1.15; color: var(--cobble-cream);
}
.cobble-hero-intro { margin: 6px 0 0; max-width: 62ch; color: var(--cobble-muted); font-size: 14px; }
.cobble-admin .cobble-shell { display: grid; grid-template-columns: 252px minmax(0, 1fr); gap: 24px; align-items: start; margin-top: 18px; }
.cobble-admin .cobble-main { min-width: 0; }
.cobble-admin .cobble-main > .cobble-card { margin-top: 0; }
.cobble-nav {
  position: sticky; top: 48px; max-height: calc(100vh - 64px); overflow-y: auto;
  padding: 14px 12px 16px; background: #fff; border: 1px solid var(--cobble-line); border-radius: 12px;
}
.cobble-nav ol, .cobble-nav ul { margin: 0; padding: 0; list-style: none; }
.cobble-nav-progress { padding: 0 6px 12px; margin-bottom: 4px; border-bottom: 1px solid var(--cobble-line); }
.cobble-nav-progress-text { margin: 0 0 6px; font-size: 12px; font-weight: 600; color: #50575e; }
.cobble-meter { display: block; width: 100%; height: 8px; border: 0; border-radius: 99px; background: var(--cobble-line); overflow: hidden; -webkit-appearance: none; appearance: none; }
.cobble-meter::-webkit-progress-bar { background: var(--cobble-line); }
.cobble-meter::-webkit-progress-value { background: var(--cobble-gold-dark); border-radius: 99px; }
.cobble-meter::-moz-progress-bar { background: var(--cobble-gold-dark); border-radius: 99px; }
.cobble-nav-group { margin-top: 8px; border-top: 1px solid var(--cobble-line); padding-top: 6px; }
.cobble-nav-group > summary {
  display: flex; align-items: center; gap: 8px; min-height: 40px; padding: 6px 8px;
  border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; list-style: none;
}
.cobble-nav-group > summary::-webkit-details-marker { display: none; }
.cobble-nav-group > summary::after {
  content: ""; flex: none; width: 7px; height: 7px; margin: 0 4px 3px 2px;
  border-right: 2px solid #50575e; border-bottom: 2px solid #50575e; transform: rotate(45deg);
}
.cobble-nav-group[open] > summary::after { transform: rotate(-135deg); margin-bottom: -2px; }
.cobble-nav-group > summary:hover { background: var(--cobble-paper); }
.cobble-nav-group > summary:focus-visible { outline: 2px solid var(--cobble-gold-dark); outline-offset: 1px; }
.cobble-nav-group-title { flex: none; }
.cobble-nav-here { flex: 1 1 auto; min-width: 0; margin-left: auto; text-align: right; font-size: 12px; font-weight: 400; color: #50575e; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.cobble-nav-group[open] .cobble-nav-here { visibility: hidden; }
.cobble-nav-steps a, .cobble-nav-support {
  display: flex; align-items: center; gap: 10px; min-height: 36px; padding: 6px 8px;
  border-radius: 8px; color: #1d2327; font-size: 13px; text-decoration: none;
}
.cobble-nav a:hover { background: var(--cobble-paper); }
.cobble-nav a:focus-visible { outline: 2px solid var(--cobble-gold-dark); outline-offset: 1px; }
.cobble-nav a[aria-current] { background: var(--cobble-ink); color: var(--cobble-cream); }
.cobble-nav-num {
  flex: none; display: grid; place-items: center; width: 22px; height: 22px;
  border: 1px solid var(--cobble-line); border-radius: 50%; background: #fff; color: #50575e; font-size: 11px; font-weight: 600;
}
.cobble-nav li.is-done > a .cobble-nav-num { background: var(--cobble-gold-dark); border-color: var(--cobble-gold-dark); color: #fff; }
.cobble-nav a[aria-current] .cobble-nav-num { background: var(--cobble-cream); border-color: var(--cobble-cream); color: var(--cobble-ink); }
.cobble-admin .cobble-card {
  max-width: 1100px; margin: 0 0 20px; padding: 22px 26px; background: #fff;
  border: 1px solid var(--cobble-line); border-top: 3px solid var(--acre-accent); border-radius: 8px;
}
.cobble-admin .cobble-card h2 { font-family: var(--cobble-display); font-size: 22px; font-weight: 400; color: var(--cobble-ink); }
.cobble-admin .button-primary,
body.wp-admin .cobble-admin .button-primary {
  background: var(--acre-accent); border-color: var(--cobble-gold-dark); color: #fff; font-weight: 600;
}
.cobble-admin .button-primary:hover, .cobble-admin .button-primary:focus,
body.wp-admin .cobble-admin .button-primary:hover, body.wp-admin .cobble-admin .button-primary:focus {
  background: color-mix(in srgb, var(--acre-accent) 86%, #fff); border-color: var(--cobble-gold-dark); color: #fff;
}
.cobble-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin-top: 24px; }
.cobble-support { max-width: 800px; }
.cobble-docs-lede { margin: -2px 0 18px; font-size: 15px; color: #50575e; }
.cobble-docs-list { margin: 0 0 16px 20px; list-style: disc; }
.cobble-docs-list li { margin: 0 0 8px; }
.cobble-nav-sub { margin: 10px 8px 4px; font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: #646970; }
.cobble-nav-note { margin: 8px; font-size: 12px; color: #646970; }
.cobble-nav-topics a { display: block; min-height: 32px; padding: 6px 8px 6px 18px; border-radius: 8px; color: #1d2327; font-size: 13px; text-decoration: none; }
.cobble-docs-body h2, .cobble-docs-body h3, .cobble-docs-body h4 { margin: 1.2em 0 .4em; }
.cobble-docs-code { max-width: 100%; overflow: auto; padding: 12px 14px; background: #f6f7f7; border-radius: 6px; }
.cobble-docs-table { overflow: auto; }
.cobble-docs-foot { color: #646970; font-size: 12px; }
.acreline-support-checks { margin: 0 0 16px; padding: 0; list-style: none; }
.acreline-support-checks li { display: grid; grid-template-columns: 5.5rem 1fr; gap: 2px 10px; margin: 0 0 8px; padding: 8px 10px; background: #f6f7f7; border-radius: 6px; }
.acreline-support-checks li span { grid-column: 2; color: #646970; }
.acreline-support-checks .is-problem { background: #fcf0f1; }
.acreline-support-checks .is-check { background: #fcf9e8; }
.acreline-ticket label { display: block; font-weight: 600; margin-bottom: 4px; }
.cobble-card .ks-wizard { max-width: none; margin: 0; }
.cobble-card .ks-wizard__panel { border: 0; box-shadow: none; padding: 0; }
@media (max-width: 960px) {
  .cobble-admin .cobble-shell { grid-template-columns: minmax(0, 1fr); }
  .cobble-nav { position: static; max-height: none; }
}
@media (max-width: 782px) {
  .cobble-hero { padding: 20px; }
  .cobble-admin .cobble-hero-title { font-size: 24px; }
}

/* Form wrapper */
.ks-form { display: flex; flex-direction: column; gap: 0; }

/* Panels */
.ks-panels {
  display: flex; flex-direction: column; gap: 16px;
  padding: 20px 0;
}

/* Card */
.ks-card {
  background: #fff;
  border: 1px solid #e5e5e5;
  border-radius: 10px;
  overflow: hidden;
}
.ks-card-head {
  display: flex; align-items: flex-start; gap: 14px;
  padding: 20px 24px 16px;
  border-bottom: 1px solid #f0f0f0;
}
.ks-card-icon {
  font-size: 1.4rem; line-height: 1;
  width: 36px; height: 36px; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  background: #f0f7f4; border-radius: 8px;
}
.ks-card-title { font-size: .95rem; font-weight: 700; color: #1a1a1a; margin: 0 0 3px; }
.ks-card-desc { font-size: .82rem; color: #666; margin: 0; line-height: 1.4; }
.ks-code { background: #f0f0f1; padding: 1px 6px; border-radius: 4px; font-size: .8rem; font-family: monospace; }

/* Toggle grid */
.ks-toggles { padding: 16px 24px; }
.ks-toggles-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 8px;
  padding: 16px 24px;
}

/* Toggle switch */
.ks-toggle-wrap {
  display: flex; align-items: center; gap: 10px;
  padding: 8px 10px; border-radius: 8px;
  cursor: pointer; transition: background .12s;
}
.ks-toggle-wrap:hover { background: #f8f8f8; }
.ks-toggle-input { position: absolute; opacity: 0; width: 0; height: 0; }
.ks-toggle-switch {
  position: relative; flex-shrink: 0;
  width: 40px; height: 22px;
  background: #ccc; border-radius: 11px;
  transition: background .2s;
}
.ks-toggle-switch::after {
  content: ""; position: absolute;
  width: 16px; height: 16px; border-radius: 50%;
  background: #fff; top: 3px; left: 3px;
  transition: transform .2s, box-shadow .2s;
  box-shadow: 0 1px 3px rgba(0,0,0,.2);
}
.ks-toggle-input:checked + .ks-toggle-switch { background: var(--acre-accent); }
.ks-toggle-input:checked + .ks-toggle-switch::after { transform: translateX(18px); }
.ks-toggle-input:focus-visible + .ks-toggle-switch { outline: 3px solid var(--acre-accent); outline-offset: 2px; }
.ks-toggle-text { font-size: .85rem; font-weight: 500; color: #333; line-height: 1.3; }

/* Select field */
.ks-select-row {
  display: flex; align-items: center; gap: 16px;
  padding: 12px 24px; border-bottom: 1px solid #f5f5f5;
  flex-wrap: wrap;
}
.ks-select-row label { font-size: .875rem; font-weight: 600; color: #333; min-width: 140px; }
.ks-select-row select {
  border: 1px solid #ddd; border-radius: 6px;
  padding: 6px 10px; font-size: .875rem; color: #333;
  background: #fff; cursor: pointer;
}
.ks-select-row .ks-field-hint { font-size: .78rem; color: #888; margin: 0; flex-basis: 100%; padding-left: 156px; }

/* Text fields */
.ks-fields { padding: 16px 24px; display: flex; flex-direction: column; gap: 12px; }
.ks-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
@media (max-width: 640px) { .ks-field-row { grid-template-columns: 1fr; } }
.ks-field label { display: block; font-size: .82rem; font-weight: 600; color: #555; margin-bottom: 5px; }
.ks-schemes {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(7.5rem, 1fr));
  gap: 10px;
  padding: 16px 24px 8px;
}
.ks-scheme {
  position: relative;
  display: flex; flex-direction: column; gap: 8px;
  border: 2px solid #e5e5e5; border-radius: 10px;
  padding: 10px 10px 12px; background: #fff;
  cursor: pointer;
}
.ks-scheme input { position: absolute; opacity: 0; pointer-events: none; }
.ks-scheme:has(input:checked),
.ks-scheme:has(input:focus-visible) { border-color: var(--acre-accent); box-shadow: 0 0 0 1px var(--acre-accent); }
.ks-scheme-swatch { display: flex; height: 28px; border-radius: 6px; overflow: hidden; border: 1px solid #eee; }
.ks-scheme-swatch span { flex: 1; }
.ks-scheme strong { font-size: .8rem; font-weight: 650; color: #222; }
.ks-color-row { display: flex; align-items: center; gap: 8px; }
.ks-color-row input[type="color"] {
  width: 44px; height: 36px; padding: 0; border: 1px solid #ddd;
  border-radius: 7px; background: #fff; cursor: pointer;
}
.ks-color-hex { width: 7.5rem !important; font-family: ui-monospace, monospace; }

.ks-field input[type="text"],
.ks-field input[type="number"],
.ks-field input[type="url"],
.ks-field textarea {
  width: 100%; border: 1px solid #ddd; border-radius: 7px;
  padding: 8px 12px; font-size: .875rem; color: #333;
  background: #fff; box-sizing: border-box;
  transition: border-color .15s, box-shadow .15s;
}
.ks-field textarea { min-height: 5.5rem; resize: vertical; }
.ks-field input:focus,
.ks-field textarea:focus {
  border-color: var(--acre-accent); outline: none;
  box-shadow: 0 0 0 3px rgba(21,85,57,.12);
}
.ks-field-hint { font-size: .76rem; color: #888; margin: 4px 0 0; }

/* Market preview */
.ks-market-preview { padding: 16px 24px 20px; border-top: 1px solid #f0f0f0; }
.ks-preview-label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #888; margin: 0 0 10px; }
.ks-preview-band {
  background: var(--acre-accent); border-radius: 10px;
  display: flex; flex-wrap: wrap; gap: 0;
  padding: 16px 20px;
}
.ks-prev-stat { flex: 1; min-width: 100px; padding: 6px 12px; display: flex; flex-direction: column; gap: 4px; }
.ks-prev-stat strong { font-size: 1.3rem; font-weight: 800; color: #fff; }
.ks-prev-stat strong small { font-size: .75rem; font-weight: 500; opacity: .8; }
.ks-prev-stat span { font-size: .72rem; font-weight: 700; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: .05em; }
.ks-prev-asof { width: 100%; font-size: .72rem; color: rgba(255,255,255,.45); margin: 8px 0 0; padding: 8px 12px 0; border-top: 1px solid rgba(255,255,255,.12); }

/* Sticky save bar */
.ks-save-bar {
  position: fixed; bottom: 0; left: 160px; right: 0;
  background: #fff; border-top: 1px solid #e5e5e5;
  box-shadow: 0 -2px 12px rgba(0,0,0,.06);
  display: flex; align-items: center; justify-content: flex-end;
  gap: 14px; padding: 12px 32px;
  z-index: 100;
}
@media (max-width: 782px) { .ks-save-bar { left: 0; padding: 12px 16px; } }
.ks-save-status { font-size: .82rem; color: #166534; font-weight: 600; }
.ks-save-btn {
  display: inline-flex; align-items: center; gap: 7px;
  background: var(--acre-accent); color: #fff;
  border: none; border-radius: 8px;
  padding: 10px 22px; font-size: .9rem; font-weight: 700;
  cursor: pointer; transition: background .15s, transform .1s;
}
.ks-save-btn svg { width: 16px; height: 16px; }
.ks-save-btn:hover { background: #1a6a47; }
.ks-save-btn:active { transform: scale(.98); }
.ks-save-btn:focus-visible { outline: 3px solid var(--acre-accent); outline-offset: 3px; }
';
}

// ─── Inline JS ────────────────────────────────────────────────────────────────

function ks_settings_js(): string
{
    $schemes = wp_json_encode(ColorSchemes::all());

    return 'var ACRELINE_SETTINGS_SCHEMES = '.$schemes.';
jQuery(function($){
  /* Auto-dismiss saved toast */
  var toast = document.getElementById("ksSavedToast");
  if(toast){ setTimeout(function(){ toast.style.opacity="0"; toast.style.transition="opacity .4s"; setTimeout(function(){ toast.remove(); },400); }, 3000); }

  /* Track unsaved changes */
  var dirty = false;
  $("#ksSettingsForm").on("change input","input,select,textarea",function(){ dirty=true; $("#ksSaveStatus").text("Unsaved changes"); });
  $("#ksSettingsForm").on("submit",function(){ dirty=false; });
  $(window).on("beforeunload",function(e){ if(dirty){ e.preventDefault(); return "You have unsaved changes."; } });

  function fillHex($color){
    $color.closest(".ks-color-row").find(".ks-color-hex").val($color.val());
  }
  $(".ks-field--color input[type=color]").each(function(){ fillHex($(this)); });
  $("#ksSettingsForm").on("input", ".ks-field--color input[type=color]", function(){ fillHex($(this)); });
  $("#ksSettingsForm").on("input", ".ks-color-hex", function(){
    var v = String(this.value || "");
    if(/^#[0-9A-Fa-f]{6}$/.test(v)){
      $(this).closest(".ks-color-row").find("input[type=color]").val(v);
    }
  });
  $("#ksSettingsForm").on("change", "input[name=\'ks[ks_color_scheme]\']", function(){
    var s = ACRELINE_SETTINGS_SCHEMES[this.value];
    if(!s) return;
    $("#ks_ks_accent").val(s.accent).trigger("input");
    $("#ks_ks_paper").val(s.paper).trigger("input");
    $("#ks_ks_ink").val(s.ink).trigger("input");
  });
  $("#ksSettingsForm").on("submit", function(){
    $(".ks-color-hex").each(function(){
      var v = String(this.value || "");
      if(/^#[0-9A-Fa-f]{6}$/.test(v)){
        $(this).closest(".ks-color-row").find("input[type=color]").val(v);
      }
    });
  });
});
';
}

// ─── Render helpers (internal) ────────────────────────────────────────────────

function ks_render_color_scheme_fields(): void
{
    $current = ColorSchemes::sanitizeKey((string) ks_setting('ks_color_scheme', ColorSchemes::defaultKey()));
    echo '<div class="ks-schemes" role="radiogroup" aria-label="'.esc_attr__('Color styles', 'acreline').'">';
    foreach (ColorSchemes::all() as $key => $scheme) {
        $id = 'ks_scheme_'.esc_attr($key);
        echo '<label class="ks-scheme" for="'.esc_attr($id).'">';
        printf(
            '<input type="radio" id="%1$s" name="ks[ks_color_scheme]" value="%2$s"%3$s>',
            esc_attr($id),
            esc_attr($key),
            checked($key, $current, false)
        );
        echo '<span class="ks-scheme-swatch" aria-hidden="true">';
        echo '<span style="background:'.esc_attr($scheme['accent']).'"></span>';
        echo '<span style="background:'.esc_attr($scheme['paper']).'"></span>';
        echo '<span style="background:'.esc_attr($scheme['ink']).'"></span>';
        echo '</span>';
        echo '<strong>'.esc_html($scheme['label']).'</strong>';
        echo '</label>';
    }
    echo '</div>';
    echo '<div class="ks-fields">';
    echo '<div class="ks-field-row">';
    ks_color('ks_accent', __('Accent', 'acreline'));
    ks_color('ks_paper', __('Paper', 'acreline'));
    echo '</div>';
    echo '<div class="ks-field-row">';
    ks_color('ks_ink', __('Ink', 'acreline'));
    echo '<div></div>';
    echo '</div>';
    ks_tog('ks_show_style_switcher', __('Show front-end color style switcher', 'acreline'));
    echo '<p class="ks-field-hint">'.esc_html__('The floating “Colors” chip. On by default for the concept demo. Turn off on a buyer site. Same control as Customize → Colors.', 'acreline').'</p>';
    echo '</div>';
}

function ks_color(string $key, string $label): void
{
    $value = sanitize_hex_color((string) ks_setting($key)) ?: '#1f6b4a';
    $id = 'ks_'.esc_attr($key);
    echo '<div class="ks-field ks-field--color">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<div class="ks-color-row">';
    echo '<input type="color" id="'.esc_attr($id).'" name="ks['.esc_attr($key).']" value="'.esc_attr($value).'">';
    echo '<input type="text" class="ks-color-hex" value="'.esc_attr($value).'" maxlength="7" spellcheck="false" aria-label="'.esc_attr($label.' hex').'">';
    echo '</div>';
    echo '</div>';
}

/** Render a visual toggle switch row. */
function ks_tog(string $key, string $label): void
{
    $on = (string) ks_setting($key) !== '0';
    $id = 'ks_'.esc_attr($key);
    echo '<label class="ks-toggle-wrap" for="'.esc_attr($id).'">';
    echo '<input class="ks-toggle-input" type="checkbox" id="'.esc_attr($id).'" name="ks['.esc_attr($key).']" value="1"'.checked($on, true, false).'>';
    echo '<span class="ks-toggle-switch" aria-hidden="true"></span>';
    echo '<span class="ks-toggle-text">'.esc_html($label).'</span>';
    echo '</label>';
}

/** Public contact / showing form consent checkbox. */
function ks_render_consent_field(string $id = 'leadConsent'): string
{
    if (! Compliance::flag('ks_consent_enable')) {
        return '';
    }

    $disclosure = Compliance::consentDisclosure();
    $sms = Compliance::consentSms();

    ob_start();
    ?>
    <div class="field field-span field-consent">
      <input type="checkbox" id="<?php echo esc_attr($id); ?>" name="lead_consent" value="1" required>
      <label for="<?php echo esc_attr($id); ?>">
        <span><?php echo esc_html($disclosure); ?></span>
        <?php if ($sms !== '') { ?>
          <span class="field-consent__extra"><?php echo esc_html($sms); ?></span>
        <?php } ?>
      </label>
    </div>
    <?php

    return (string) ob_get_clean();
}

/** Theme_mod toggle for the Compliance tab. */
function ks_mod_tog(string $key, string $label): void
{
    $on = Compliance::flag($key);
    $id = 'ks_mod_'.esc_attr($key);
    echo '<label class="ks-toggle-wrap" for="'.esc_attr($id).'">';
    echo '<input class="ks-toggle-input" type="checkbox" id="'.esc_attr($id).'" name="ks_mod['.esc_attr($key).']" value="1"'.checked($on, true, false).'>';
    echo '<span class="ks-toggle-switch" aria-hidden="true"></span>';
    echo '<span class="ks-toggle-text">'.esc_html($label).'</span>';
    echo '</label>';
}

/** Theme_mod text input for the Compliance tab. */
function ks_mod_txt(string $key, string $label, string $placeholder = ''): void
{
    $value = Compliance::text($key);
    $id = 'ks_mod_'.esc_attr($key);
    echo '<div class="ks-field">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<input type="text" id="'.esc_attr($id).'" name="ks_mod['.esc_attr($key).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($placeholder).'">';
    echo '</div>';
}

/** Theme_mod URL input for the Compliance tab. */
function ks_mod_url(string $key, string $label, string $placeholder = ''): void
{
    $value = Compliance::text($key);
    $id = 'ks_mod_'.esc_attr($key);
    echo '<div class="ks-field">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<input type="url" id="'.esc_attr($id).'" name="ks_mod['.esc_attr($key).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($placeholder).'">';
    echo '</div>';
}

/** Theme_mod textarea for the Compliance tab. */
function ks_mod_area(string $key, string $label, string $hint = ''): void
{
    $value = (string) get_theme_mod($key, '');
    $id = 'ks_mod_'.esc_attr($key);
    echo '<div class="ks-field">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<textarea id="'.esc_attr($id).'" name="ks_mod['.esc_attr($key).']" rows="4">'.esc_textarea($value).'</textarea>';
    if ($hint !== '') {
        echo '<p class="ks-field-hint">'.esc_html($hint).'</p>';
    }
    echo '</div>';
}

/** Render a text input field. */
function ks_txt(string $key, string $label, string $placeholder = ''): void
{
    $value = (string) ks_setting($key);
    $id = 'ks_'.esc_attr($key);
    echo '<div class="ks-field">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<input type="text" id="'.esc_attr($id).'" name="ks['.esc_attr($key).']" value="'.esc_attr($value).'" placeholder="'.esc_attr($placeholder).'">';
    echo '</div>';
}

/** Render a select field row. */
/**
 * @param  array<string, string>  $options
 */
function ks_sel(string $key, string $label, array $options, string $hint = ''): void
{
    $current = (string) ks_setting($key);
    $id = 'ks_'.esc_attr($key);
    echo '<div class="ks-select-row">';
    echo '<label for="'.esc_attr($id).'">'.esc_html($label).'</label>';
    echo '<select id="'.esc_attr($id).'" name="ks['.esc_attr($key).']">';
    foreach ($options as $val => $text) {
        echo '<option value="'.esc_attr($val).'" '.selected($current, $val, false).'>'.esc_html($text).'</option>';
    }
    echo '</select>';
    if ($hint !== '') {
        echo '<p class="ks-field-hint">'.esc_html($hint).'</p>';
    }
    echo '</div>';
}

/* ── Legacy helpers kept for backward compat (used nowhere externally, but
   defensive in case other plugins call them) ─────────────────────────────── */
function ks_settings_section(string $title, string $desc): void {}
function ks_toggle_field(string $key, string $label): void
{
    ks_tog($key, $label);
}
function ks_text_field(string $key, string $label, string $desc): void
{
    ks_txt($key, $label, $desc);
}
/** @param array<string, string> $options */
function ks_select_field(string $key, string $label, array $options): void
{
    ks_sel($key, $label, $options);
}

// ─── Market snapshot shortcode ────────────────────────────────────────────────

add_shortcode('acreline_market_snapshot', function (): string {
    if ((string) ks_setting('market_show_snapshot') === '0') {
        return '';
    }

    $medianPrice = sanitize_text_field((string) ks_setting('market_median_price'));
    $avgDom = sanitize_text_field((string) ks_setting('market_avg_dom'));
    $inventory = sanitize_text_field((string) ks_setting('market_inventory_months'));
    $yoy = sanitize_text_field((string) ks_setting('market_yoy_change'));
    $asOf = sanitize_text_field((string) ks_setting('market_as_of'));

    if (! $medianPrice && ! $avgDom && ! $inventory && ! $yoy) {
        return '';
    }

    $stats = [];
    if ($medianPrice) {
        $stats[] = ['value' => esc_html($medianPrice),                                                      'label' => esc_html__('Median sale price', 'acreline')];
    }
    if ($avgDom) {
        $stats[] = ['value' => esc_html($avgDom).' <span>'.esc_html__('days', 'acreline').'</span>',       'label' => esc_html__('Avg. days on market', 'acreline')];
    }
    if ($inventory) {
        $stats[] = ['value' => esc_html($inventory).' <span>'.esc_html__('mo', 'acreline').'</span>',      'label' => esc_html__('Months of inventory', 'acreline')];
    }
    if ($yoy) {
        $stats[] = ['value' => esc_html($yoy),                                                              'label' => esc_html__('Year-over-year', 'acreline')];
    }

    $html = '<div class="market-snapshot market-snapshot--'.count($stats).'">';
    foreach ($stats as $stat) {
        $html .= '<div class="market-stat"><strong>'.$stat['value'].'</strong><span>'.$stat['label'].'</span></div>';
    }
    if ($asOf) {
        $html .= '<p class="market-as-of">'.esc_html__('As of', 'acreline').' '.esc_html($asOf).'</p>';
    }
    $html .= '</div>';

    return $html;
});
