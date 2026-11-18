<?php

use App\Support\ColorSchemes;

/**
 * Plugin Name:       Acreline Demo Bar
 * Plugin URI:        https://acreline.matthummel.com/
 * Description:       Purchase bar for the Acreline demo site: color styles, a Get this theme button, and a sample-content strip. Demo sites only. Do not install it on a buyer's site.
 * Version:           1.0.0
 * Requires at least: 6.6
 * Requires PHP:      8.3
 * Author:            Matt Hummel
 * Author URI:        https://matthummel.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       acreline-demo-bar
 */
defined('ABSPATH') || exit;

define('ACDB_VERSION', '1.0.0');
define('ACDB_FILE', __FILE__);
define('ACDB_DIR', plugin_dir_path(__FILE__));
define('ACDB_URL', plugin_dir_url(__FILE__));
define('ACDB_OPTION', 'acreline_demo_bar');

// Plugins load before the theme. An empty id keeps Freemius off on the concept demo.
if (! defined('ACRELINE_FREEMIUS_ID')) {
    define('ACRELINE_FREEMIUS_ID', '');
}

/**
 * Acreline (or a child of it) is the active theme.
 */
function acdb_theme_ready(): bool
{
    return get_template() === 'acreline';
}

/**
 * @return array{link: string, show_strip: int, photo: int, tagline: string, button_label: string, button_url: string}
 */
function acdb_settings(): array
{
    $saved = get_option(ACDB_OPTION, []);
    $saved = is_array($saved) ? $saved : [];

    return [
        'link' => isset($saved['link']) ? (string) $saved['link'] : 'https://matthummel.com/product/acreline/',
        'show_strip' => array_key_exists('show_strip', $saved) ? (int) $saved['show_strip'] : 1,
        'photo' => isset($saved['photo']) ? (int) $saved['photo'] : 0,
        'tagline' => isset($saved['tagline']) ? (string) $saved['tagline'] : '',
        'button_label' => isset($saved['button_label']) ? (string) $saved['button_label'] : '',
        'button_url' => isset($saved['button_url']) ? (string) $saved['button_url'] : '',
    ];
}

/**
 * @param  mixed  $in
 * @return array{link: string, show_strip: int, photo: int, tagline: string, button_label: string, button_url: string}
 */
function acdb_sanitize($in): array
{
    $in = is_array($in) ? $in : [];

    return [
        'link' => esc_url_raw((string) ($in['link'] ?? '')),
        'show_strip' => empty($in['show_strip']) ? 0 : 1,
        'photo' => absint($in['photo'] ?? 0),
        'tagline' => mb_substr(trim(sanitize_text_field((string) ($in['tagline'] ?? ''))), 0, 120),
        'button_label' => mb_substr(trim(sanitize_text_field((string) ($in['button_label'] ?? ''))), 0, 30),
        'button_url' => esc_url_raw((string) ($in['button_url'] ?? '')),
    ];
}

function acdb_active(): bool
{
    return ! is_admin() && ! is_feed() && acdb_theme_ready();
}

function acdb_icon(string $name): string
{
    $paths = [
        'palette' => '<path d="M12 3a9 9 0 1 0 0 18c1.2 0 2-.8 2-1.8 0-.5-.2-.9-.5-1.3-.3-.4-.5-.8-.5-1.3 0-1 .8-1.8 1.8-1.8H17a4 4 0 0 0 4-4C21 6.5 17 3 12 3z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10.5" cy="7.5" r="1"/><circle cx="15" cy="7.5" r="1"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
    ];
    $svg = '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($paths[$name] ?? '').'</svg>';

    return wp_kses($svg, [
        'svg' => [
            'class' => true,
            'viewbox' => true,
            'viewBox' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true,
            'stroke-linecap' => true,
            'stroke-linejoin' => true,
            'aria-hidden' => true,
            'focusable' => true,
        ],
        'path' => ['d' => true],
        'circle' => ['cx' => true, 'cy' => true, 'r' => true],
    ]);
}

/**
 * @return array<string, array{label: string, accent: string}>
 */
function acdb_schemes(): array
{
    if (! class_exists(ColorSchemes::class)) {
        return [];
    }

    $out = [];
    foreach (ColorSchemes::all() as $key => $scheme) {
        $out[(string) $key] = [
            'label' => (string) $scheme['label'],
            'accent' => (string) $scheme['accent'],
        ];
    }

    return $out;
}

function acdb_prepaint(): void
{
    if (! acdb_active()) {
        return;
    }

    $js = "(function(d){try{var t=new URLSearchParams(location.search).get('scheme')||localStorage.getItem('ks-color-scheme');if(/^(forest|clay|navy|burgundy|harvest|lake|orchard|charcoal)$/.test(t)){d.documentElement.setAttribute('data-scheme',t)}}catch(e){}})(document);";
    // Static script from core. The pattern is Acreline's own color-style slugs.
    echo wp_get_inline_script_tag($js); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

add_action('wp_head', 'acdb_prepaint', 2);

function acdb_render(): void
{
    if (! acdb_active()) {
        return;
    }

    $settings = acdb_settings();
    $schemes = acdb_schemes();
    $current = class_exists(ColorSchemes::class)
        ? ColorSchemes::currentKey()
        : 'forest';
    $buy = (string) $settings['link'];
    $stripUrl = (string) $settings['button_url'];
    $stripLabel = (string) $settings['button_label'] !== ''
        ? (string) $settings['button_label']
        : __('Get in touch', 'acreline-demo-bar');
    ?>
	<div class="demobar" id="acdb" data-demobar>
		<div class="demobar-in">
			<span class="demobar-brand"><?php echo acdb_icon('palette'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses in acdb_icon.?><strong><?php esc_html_e('Acreline', 'acreline-demo-bar'); ?></strong> <span class="demobar-tag"><?php esc_html_e('Theme demo', 'acreline-demo-bar'); ?></span></span>
			<div class="demobar-sw">
				<?php if ($schemes !== []) { ?>
					<div class="themesw" role="group" aria-label="<?php esc_attr_e('Demo color style', 'acreline-demo-bar'); ?>">
						<span class="themesw-label"><?php echo acdb_icon('palette'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses in acdb_icon.?><span><?php esc_html_e('Style', 'acreline-demo-bar'); ?></span></span>
						<?php foreach ($schemes as $key => $scheme) { ?>
							<button type="button" class="tsw" data-set-theme="<?php echo esc_attr($key); ?>" title="<?php echo esc_attr($scheme['label']); ?>" aria-pressed="<?php echo $key === $current ? 'true' : 'false'; ?>">
								<span class="tsw-sw" style="<?php echo esc_attr('--sw-a:'.$scheme['accent'].';--sw-b:'.$scheme['accent']); ?>" aria-hidden="true"></span>
								<span class="tsw-l"><?php echo esc_html($scheme['label']); ?></span>
							</button>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
			<div class="demobar-r">
				<?php if ($buy !== '') { ?>
					<a class="demobar-cta" href="<?php echo esc_url($buy); ?>" target="_blank" rel="noopener"><?php esc_html_e('Get this theme', 'acreline-demo-bar'); ?><?php echo acdb_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses in acdb_icon.?><span class="sr"> <?php esc_html_e('(opens in a new tab)', 'acreline-demo-bar'); ?></span></a>
				<?php } ?>
				<button type="button" class="demobar-x" data-demobar-close><?php echo acdb_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses in acdb_icon.?><span class="sr"><?php esc_html_e('Hide the demo bar', 'acreline-demo-bar'); ?></span></button>
			</div>
		</div>
		<?php if (! empty($settings['show_strip'])) { ?>
			<div class="demobar-strip">
				<div class="demobar-strip-in">
					<?php
                    if ((int) $settings['photo'] > 0) {
                        echo wp_get_attachment_image((int) $settings['photo'], 'thumbnail', false, [
                            'class' => 'demobar-photo',
                            'alt' => '',
                            'loading' => 'lazy',
                            'width' => 28,
                            'height' => 28,
                        ]);
                    }
		    ?>
					<p class="demobar-note"><strong><?php esc_html_e('Demo content included.', 'acreline-demo-bar'); ?></strong> <span class="demobar-more"><?php esc_html_e('The homes, photos, and text here are samples. Phones are 555 numbers. Emails use @acreline-concept.test.', 'acreline-demo-bar'); ?></span></p>
					<?php if ((string) $settings['tagline'] !== '') { ?>
						<p class="demobar-by"><?php echo esc_html((string) $settings['tagline']); ?></p>
					<?php } ?>
					<?php if ($stripUrl !== '') { ?>
						<a class="demobar-cta" href="<?php echo esc_url($stripUrl); ?>" target="_blank" rel="noopener"><?php echo esc_html($stripLabel); ?><?php echo acdb_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses in acdb_icon.?><span class="sr"> <?php esc_html_e('(opens in a new tab)', 'acreline-demo-bar'); ?></span></a>
					<?php } ?>
				</div>
			</div>
		<?php } ?>
	</div>
	<?php
    echo wp_get_inline_script_tag("try{if(sessionStorage.getItem('ks-demobar')==='hidden'){var bar=document.getElementById('acdb');if(bar){bar.hidden=true}}}catch(e){}"); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static script built by core.
}

add_action('wp_body_open', 'acdb_render', 5);

function acdb_assets(): void
{
    if (! acdb_active()) {
        return;
    }

    wp_enqueue_style('acreline-demo-bar', ACDB_URL.'assets/demo-bar.css', [], ACDB_VERSION);
    wp_enqueue_script('acreline-demo-bar', ACDB_URL.'assets/demo-bar.js', [], ACDB_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
}

add_action('wp_enqueue_scripts', 'acdb_assets');

function acdb_menu(): void
{
    add_options_page(
        __('Demo bar', 'acreline-demo-bar'),
        __('Demo bar', 'acreline-demo-bar'),
        'manage_options',
        'acreline-demo-bar',
        'acdb_page'
    );
}

add_action('admin_menu', 'acdb_menu');

function acdb_register(): void
{
    register_setting('acdb', ACDB_OPTION, [
        'type' => 'array',
        'sanitize_callback' => 'acdb_sanitize',
        'default' => [],
    ]);
}

add_action('admin_init', 'acdb_register');

function acdb_admin_assets(string $hook): void
{
    if ($hook !== 'settings_page_acreline-demo-bar') {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script('acreline-demo-bar-admin', ACDB_URL.'assets/admin.js', [], ACDB_VERSION, ['in_footer' => true]);
}

add_action('admin_enqueue_scripts', 'acdb_admin_assets');

function acdb_page(): void
{
    if (! current_user_can('manage_options')) {
        return;
    }

    $settings = acdb_settings();
    $photo = (int) $settings['photo'];
    ?>
	<div class="wrap">
		<h1><?php esc_html_e('Demo bar', 'acreline-demo-bar'); ?></h1>
		<p><?php esc_html_e('The purchase bar on the concept demo (acreline.matthummel.com): color styles, a Get this theme button, and a strip that says the listings are samples. It is not part of the buyer theme zip. Deactivate this plugin and the bar is gone.', 'acreline-demo-bar'); ?></p>
		<?php if (! acdb_theme_ready()) { ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e('Acreline is not the active theme, so the bar stays hidden.', 'acreline-demo-bar'); ?></p></div>
		<?php } ?>
		<form method="post" action="options.php">
			<?php settings_fields('acdb'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="acdb-link"><?php esc_html_e('“Get this theme” link', 'acreline-demo-bar'); ?></label></th>
					<td>
						<input type="url" class="regular-text" id="acdb-link" name="<?php echo esc_attr(ACDB_OPTION); ?>[link]" value="<?php echo esc_attr($settings['link']); ?>" placeholder="https://">
						<p class="description"><?php esc_html_e('Default is the shop product page. Leave empty to hide the button. The live demo URL stays https://acreline.matthummel.com/.', 'acreline-demo-bar'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Strip', 'acreline-demo-bar'); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr(ACDB_OPTION); ?>[show_strip]" value="1" <?php checked(! empty($settings['show_strip'])); ?>> <?php esc_html_e('Show the strip under the bar', 'acreline-demo-bar'); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e('Your photo or logo', 'acreline-demo-bar'); ?></th>
					<td>
						<input type="hidden" id="acdb-photo" name="<?php echo esc_attr(ACDB_OPTION); ?>[photo]" value="<?php echo esc_attr((string) $photo); ?>">
						<span id="acdb-photo-preview"><?php echo $photo > 0 ? wp_get_attachment_image($photo, [48, 48], false, ['style' => 'border-radius:50%;vertical-align:middle']) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core builds the image tag.?></span>
						<button type="button" class="button" id="acdb-photo-choose"><?php esc_html_e('Choose photo', 'acreline-demo-bar'); ?></button>
						<button type="button" class="button-link" id="acdb-photo-clear"><?php esc_html_e('Remove', 'acreline-demo-bar'); ?></button>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="acdb-tagline"><?php esc_html_e('Tagline', 'acreline-demo-bar'); ?></label></th>
					<td><input type="text" class="large-text" maxlength="120" id="acdb-tagline" name="<?php echo esc_attr(ACDB_OPTION); ?>[tagline]" value="<?php echo esc_attr($settings['tagline']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="acdb-label"><?php esc_html_e('Button text', 'acreline-demo-bar'); ?></label></th>
					<td><input type="text" class="regular-text" maxlength="30" id="acdb-label" name="<?php echo esc_attr(ACDB_OPTION); ?>[button_label]" value="<?php echo esc_attr($settings['button_label']); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="acdb-url"><?php esc_html_e('Button link', 'acreline-demo-bar'); ?></label></th>
					<td><input type="url" class="regular-text" id="acdb-url" name="<?php echo esc_attr(ACDB_OPTION); ?>[button_url]" value="<?php echo esc_attr($settings['button_url']); ?>" placeholder="https://"></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
