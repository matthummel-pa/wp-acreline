<?php

/**
 * Support section of Appearance → Theme Settings.
 *
 * Overview, guides from the docs repository, a ticket form, and a system report.
 * Old Appearance → Acreline Support bookmarks land on this section.
 */

namespace App;

function ks_support_email(): string
{
    $email = sanitize_email((string) apply_filters('acreline/support_email', 'hello@matthummel.com'));

    return is_email($email) ? $email : 'hello@matthummel.com';
}

function ks_support_current_topic(): string
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which guide is open; nothing is saved.
    return isset($_GET['topic']) ? sanitize_key(wp_unslash((string) $_GET['topic'])) : '';
}

/**
 * Versions and settings only. No passwords, tokens, or visitor details.
 */
function ks_support_report(): string
{
    $theme = wp_get_theme();
    $plugins = [];
    if (! function_exists('get_plugins')) {
        require_once ABSPATH.'wp-admin/includes/plugin.php';
    }
    $active = (array) get_option('active_plugins', []);
    foreach (get_plugins() as $file => $data) {
        if (in_array($file, $active, true)) {
            $plugins[] = sanitize_text_field((string) ($data['Name'] ?? $file)).' '.sanitize_text_field((string) ($data['Version'] ?? ''));
        }
    }

    $permalink = (string) get_option('permalink_structure');
    $lines = [
        'Acreline '.sanitize_text_field((string) $theme->get('Version')),
        'WordPress '.sanitize_text_field(get_bloginfo('version')),
        'PHP '.PHP_VERSION,
        'Site '.esc_url_raw(home_url('/')),
        'Permalink '.($permalink !== '' ? $permalink : '(plain)'),
        'Timezone '.sanitize_text_field((string) wp_timezone_string()),
        'Language '.sanitize_text_field(get_locale()),
        'Memory '.sanitize_text_field((string) ini_get('memory_limit')),
        'Multisite '.(is_multisite() ? 'yes' : 'no'),
        'WP_DEBUG '.(defined('WP_DEBUG') && WP_DEBUG ? 'on' : 'off'),
        'Build manifest '.(is_readable(get_theme_file_path('public/build/manifest.json')) ? 'yes' : 'no'),
        'Vendor autoload '.(is_readable(get_theme_file_path('vendor/autoload.php')) ? 'yes' : 'no'),
        'Active plugins: '.($plugins === [] ? '(none)' : implode('; ', $plugins)),
    ];

    return implode("\n", $lines);
}

/**
 * @return list<array{label: string, state: string, detail: string}>
 */
function ks_support_checks(): array
{
    $wpOk = version_compare(get_bloginfo('version'), '6.6', '>=');
    $permalink = (string) get_option('permalink_structure');
    $manifest = is_readable(get_theme_file_path('public/build/manifest.json'));
    $timezone = (string) wp_timezone_string();
    $utc = in_array($timezone, ['', 'UTC', '+00:00'], true);

    return [
        [
            'label' => __('PHP 8.3 or newer', 'acreline'),
            'state' => 'ok',
            'detail' => PHP_VERSION,
        ],
        [
            'label' => __('WordPress 6.6 or newer', 'acreline'),
            'state' => $wpOk ? 'ok' : 'problem',
            'detail' => get_bloginfo('version'),
        ],
        [
            'label' => __('Pretty permalinks', 'acreline'),
            'state' => $permalink !== '' ? 'ok' : 'problem',
            'detail' => $permalink !== '' ? $permalink : __('Plain. Choose Post name under Settings → Permalinks.', 'acreline'),
        ],
        [
            'label' => __('Compiled theme assets', 'acreline'),
            'state' => $manifest ? 'ok' : 'problem',
            'detail' => $manifest
                ? __('public/build/manifest.json is present.', 'acreline')
                : __('Missing. Install the theme zip, which includes the build. A git clone needs npm run build.', 'acreline'),
        ],
        [
            'label' => __('Site timezone', 'acreline'),
            'state' => $utc ? 'check' : 'ok',
            'detail' => $utc
                ? __('Still UTC. Set a city under Settings → General so showing times are right.', 'acreline')
                : $timezone,
        ],
    ];
}

function ks_support_overview_html(): string
{
    $email = ks_support_email();
    $subject = sprintf(
        /* translators: 1: site name, 2: theme version. */
        __('Acreline support: %1$s (theme %2$s)', 'acreline'),
        wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES),
        wp_get_theme()->get('Version')
    );
    $mailto = 'mailto:'.$email.'?subject='.rawurlencode($subject);
    $checks = ks_support_checks();

    ob_start();
    ?>
    <h3><?php esc_html_e('Get help', 'acreline'); ?></h3>
    <ul class="cobble-docs-list">
      <li>
        <?php
        printf(
            /* translators: 1: link to the ticket form, 2: support email as a link. */
            esc_html__('%1$s, or email %2$s. Updates and email support come with an active licence.', 'acreline'),
            '<a href="'.esc_url(ks_settings_url('ticket')).'">'.esc_html__('Create a ticket', 'acreline').'</a>',
            '<a href="'.esc_url($mailto).'">'.esc_html($email).'</a>'
        );
    ?>
      </li>
      <li><?php esc_html_e('Purchase questions, licences, and refunds go through the store where you bought the theme.', 'acreline'); ?></li>
      <li>
        <?php
    printf(
        /* translators: %s: security address. */
        esc_html__('Found a security problem? Email %s with “Security” in the subject. Do not post it publicly.', 'acreline'),
        '<a href="'.esc_url('mailto:'.$email.'?subject='.rawurlencode('Security')).'">'.esc_html($email).'</a>'
    );
    ?>
      </li>
    </ul>

    <h3><?php esc_html_e('Site checks', 'acreline'); ?></h3>
    <ul class="acreline-support-checks">
      <?php foreach ($checks as $check) { ?>
        <li class="is-<?php echo esc_attr($check['state']); ?>">
          <strong><?php echo esc_html($check['state'] === 'ok' ? __('OK', 'acreline') : ($check['state'] === 'problem' ? __('Problem', 'acreline') : __('Check', 'acreline'))); ?></strong>
          <?php echo esc_html($check['label']); ?>
          <span><?php echo esc_html($check['detail']); ?></span>
        </li>
      <?php } ?>
    </ul>

    <h3><?php esc_html_e('Try these first', 'acreline'); ?></h3>
    <ol class="cobble-docs-list">
      <li><?php esc_html_e('Fix anything marked Problem above. A missing build manifest is the usual cause of a blank front end.', 'acreline'); ?></li>
      <li>
        <?php esc_html_e('Send a test email to yourself. If it never arrives, install an SMTP plugin. Showing requests are still saved under Bookings.', 'acreline'); ?>
        <a class="button" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=ks_support_test_email'), 'ks_support_test_email')); ?>"><?php esc_html_e('Send a test email to me', 'acreline'); ?></a>
      </li>
      <li><?php esc_html_e('If you use a page cache (LiteSpeed, WP Rocket, your host’s cache), purge it after a theme update.', 'acreline'); ?></li>
      <li>
        <?php
    printf(
        /* translators: 1: permalinks link, 2: general settings link. */
        esc_html__('Choose “Post name” under %1$s and a city timezone under %2$s.', 'acreline'),
        '<a href="'.esc_url(admin_url('options-permalink.php')).'">'.esc_html__('Settings → Permalinks', 'acreline').'</a>',
        '<a href="'.esc_url(admin_url('options-general.php')).'">'.esc_html__('Settings → General', 'acreline').'</a>'
    );
    ?>
      </li>
      <li><?php esc_html_e('Office name, phone, and hours are on the Office setup step of this page, and again under Customize → Identity.', 'acreline'); ?></li>
    </ol>

    <h3><?php esc_html_e('Install and update', 'acreline'); ?></h3>
    <ol class="cobble-docs-list">
      <li><?php esc_html_e('Requirements: WordPress 6.6 or newer and PHP 8.3 or newer.', 'acreline'); ?></li>
      <li><?php esc_html_e('Install: Appearance → Themes → Add New → Upload Theme, choose acreline.zip, then Install and Activate. Do not upload the outer seller pack.', 'acreline'); ?></li>
      <li><?php esc_html_e('With an active licence, updates appear under Dashboard → Updates. Your listings, agents, and pages stay. Purge the page cache afterwards.', 'acreline'); ?></li>
      <li><?php esc_html_e('An expired licence does not turn features off. It stops updates and email support until it is renewed.', 'acreline'); ?></li>
    </ol>

    <h3><?php esc_html_e('Report a bug', 'acreline'); ?></h3>
    <p><?php esc_html_e('Say what you did, what you expected, and what happened. Paste the system report below. It lists versions and settings, never passwords, licence keys, or visitor details.', 'acreline'); ?></p>
    <p>
      <label class="screen-reader-text" for="acreline-support-report"><?php esc_html_e('System report', 'acreline'); ?></label>
      <textarea id="acreline-support-report" class="large-text code" rows="10" readonly><?php echo esc_textarea(ks_support_report()); ?></textarea>
    </p>
    <p class="description"><?php esc_html_e('Click in the box and copy it.', 'acreline'); ?></p>
    <p class="cobble-actions">
      <a class="button button-primary" href="<?php echo esc_url(ks_settings_url('ticket')); ?>"><?php esc_html_e('Create a ticket', 'acreline'); ?></a>
      <a class="button" href="<?php echo esc_url($mailto); ?>"><?php esc_html_e('Email support', 'acreline'); ?></a>
      <a class="button" href="<?php echo esc_url(ks_docs_web_url()); ?>"><?php esc_html_e('Open the guides on GitHub', 'acreline'); ?></a>
    </p>
    <?php

    return (string) ob_get_clean();
}

/**
 * @return array{title: string, html: string, topic: string}
 */
function ks_support_pane(string $topic): array
{
    $topic = sanitize_key($topic);
    if ($topic === '') {
        $intro = '<p class="cobble-docs-lede">'.esc_html__('Install, set up, and get help with Acreline. The guides in the menu come from the documentation site. Sample listings on the concept demo are fiction.', 'acreline').'</p>';

        return [
            'title' => __('Support', 'acreline'),
            'html' => $intro.ks_support_overview_html(),
            'topic' => '',
        ];
    }

    $page = ks_docs_page($topic);
    if (is_wp_error($page)) {
        $html = '<div class="notice notice-warning inline"><p>'.esc_html($page->get_error_message()).'</p></div>';
        $html .= '<p><a href="'.esc_url(ks_support_topic_url()).'" class="cobble-docs-internal" data-acreline-topic="">'.esc_html__('Back to the support overview', 'acreline').'</a>';
        $html .= ' · <a href="'.esc_url(ks_docs_web_url()).'">'.esc_html__('Open the guides on GitHub', 'acreline').'</a></p>';

        return [
            'title' => __('Guide not available', 'acreline'),
            'html' => $html,
            'topic' => $topic,
        ];
    }

    $index = ks_docs_index();
    $summary = (string) ($index['topics'][$topic]['summary'] ?? '');
    $html = $summary !== '' ? '<p class="cobble-docs-lede">'.esc_html($summary).'</p>' : '';
    if ($page['stale']) {
        $html .= '<div class="notice notice-warning inline"><p>'.esc_html__('The documentation site could not be reached, so this is the last copy saved on your site.', 'acreline').'</p></div>';
    }
    $html .= '<div class="cobble-docs-body">'.$page['html'].'</div>';
    $refresh = wp_nonce_url(admin_url('admin-post.php?action=ks_support_refresh&topic='.rawurlencode($topic)), 'ks_support_refresh');
    $html .= '<p class="cobble-docs-foot">'
        .esc_html(sprintf(
            /* translators: %s: human time difference, such as "2 hours". */
            __('From the documentation site. Checked %s ago.', 'acreline'),
            human_time_diff((int) $page['time'])
        ))
        .' <a href="'.esc_url(ks_docs_web_url($page['file'])).'">'.esc_html__('View on GitHub', 'acreline').'</a>'
        .' · <a href="'.esc_url($refresh).'">'.esc_html__('Check for a newer version', 'acreline').'</a></p>';

    return [
        'title' => $page['title'],
        'html' => $html,
        'topic' => $topic,
    ];
}

function ks_render_support_tab(string $topic = ''): void
{
    $pane = ks_support_pane($topic);
    ?>
    <section class="cobble-card cobble-support" id="acreline-support-pane" data-topic="<?php echo esc_attr($pane['topic']); ?>">
      <div class="screen-reader-text" role="status" id="acreline-support-status"></div>
      <h2 class="cobble-support-title" id="acreline-support-title" tabindex="-1"><?php echo esc_html($pane['title']); ?></h2>
      <div class="cobble-support-content" id="acreline-support-content"><?php echo $pane['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the overview, or passed through wp_kses for a guide.?></div>
    </section>
    <?php
}

function ks_render_support_topics(string $topic, bool $fetch = true, string $tab = 'support'): void
{
    $topics = $fetch ? ks_docs_index()['topics'] : ks_docs_saved_topics();
    echo '<ul class="cobble-nav-help" role="list">';
    printf(
        '<li><a class="cobble-nav-support" href="%1$s" data-acreline-topic=""%2$s><span class="cobble-nav-label">%3$s</span></a></li>',
        esc_url(ks_support_topic_url()),
        ($tab === 'support' && $topic === '') ? ' aria-current="page"' : '',
        esc_html__('Overview', 'acreline')
    );
    printf(
        '<li><a class="cobble-nav-support" href="%1$s"%2$s><span class="cobble-nav-label">%3$s</span></a></li>',
        esc_url(ks_settings_url('ticket')),
        $tab === 'ticket' ? ' aria-current="page"' : '',
        esc_html__('Create a ticket', 'acreline')
    );
    echo '</ul>';
    if ($topics === []) {
        if ($fetch && ks_docs_enabled()) {
            echo '<p class="cobble-nav-note">'.esc_html__('The guides could not be loaded right now. The overview still works.', 'acreline').'</p>';
        }

        return;
    }
    echo '<p class="cobble-nav-sub" id="acreline-nav-guides">'.esc_html__('Guides', 'acreline').'</p>';
    echo '<ul class="cobble-nav-topics" role="list" aria-labelledby="acreline-nav-guides">';
    foreach ($topics as $slug => $item) {
        printf(
            '<li><a href="%1$s" data-acreline-topic="%2$s"%3$s>%4$s</a></li>',
            esc_url(ks_support_topic_url((string) $slug)),
            esc_attr((string) $slug),
            (string) $slug === $topic ? ' aria-current="page"' : '',
            esc_html((string) $item['title'])
        );
    }
    echo '</ul>';
}

function ks_render_support_ticket(): void
{
    $user = wp_get_current_user();
    ?>
    <section class="cobble-card cobble-support">
      <h2 class="cobble-support-title"><?php esc_html_e('Create a ticket', 'acreline'); ?></h2>
      <p class="cobble-docs-lede"><?php esc_html_e('This emails support from this site. Leave out client names, showing details, and passwords. The system report is attached as text.', 'acreline'); ?></p>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="acreline-ticket">
        <?php wp_nonce_field('ks_support_ticket'); ?>
        <input type="hidden" name="action" value="ks_support_ticket">
        <p>
          <label for="acreline-ticket-subject"><?php esc_html_e('Subject', 'acreline'); ?></label>
          <input type="text" class="large-text" id="acreline-ticket-subject" name="acreline_ticket_subject" required maxlength="140">
        </p>
        <p>
          <label for="acreline-ticket-message"><?php esc_html_e('What happened', 'acreline'); ?></label>
          <textarea class="large-text" id="acreline-ticket-message" name="acreline_ticket_message" rows="8" required maxlength="5000"></textarea>
        </p>
        <p class="description">
          <?php
            echo esc_html(sprintf(
                /* translators: %s: the signed-in user's email address. */
                __('Replies go to %s.', 'acreline'),
                $user->user_email
            ));
    ?>
        </p>
        <p class="cobble-actions">
          <button type="submit" class="button button-primary"><?php esc_html_e('Send ticket', 'acreline'); ?></button>
        </p>
      </form>
    </section>
    <?php
}

add_action('wp_ajax_ks_support_topic', function (): void {
    check_ajax_referer('ks_support', 'nonce');
    if (! current_user_can('manage_options')) {
        wp_send_json_error(['message' => __('You are not allowed to do that.', 'acreline')], 403);
    }
    $topic = isset($_POST['topic']) ? sanitize_key(wp_unslash((string) $_POST['topic'])) : '';
    $pane = ks_support_pane($topic);
    wp_send_json_success([
        'title' => $pane['title'],
        'html' => $pane['html'],
        'topic' => $pane['topic'],
        'url' => ks_support_topic_url($pane['topic']),
    ]);
});

add_action('admin_post_ks_support_refresh', function (): void {
    check_admin_referer('ks_support_refresh');
    if (! current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do that.', 'acreline'), '', ['response' => 403]);
    }
    $topic = isset($_GET['topic']) ? sanitize_key(wp_unslash((string) $_GET['topic'])) : '';
    delete_transient('acreline_docs_backoff');
    $fresh = ks_docs_index(true);
    if ($fresh['topics'] && ! $fresh['stale']) {
        ks_docs_pages_forget();
        $notice = 'docs-refreshed';
    } else {
        $notice = 'docs-failed';
    }
    wp_safe_redirect(add_query_arg('ks_notice', $notice, ks_support_topic_url($topic)));
    exit;
});

add_action('admin_post_ks_support_test_email', function (): void {
    check_admin_referer('ks_support_test_email');
    if (! current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do that.', 'acreline'), '', ['response' => 403]);
    }
    $user = wp_get_current_user();
    $sent = is_email($user->user_email) && wp_mail(
        $user->user_email,
        __('Acreline test email', 'acreline'),
        __('This is a test from Theme Settings. If you can read it, WordPress can send mail from this site.', 'acreline')
    );
    wp_safe_redirect(add_query_arg('ks_notice', $sent ? 'mail-sent' : 'mail-failed', ks_settings_url('support')));
    exit;
});

add_action('admin_post_ks_support_ticket', function (): void {
    if (! current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do that.', 'acreline'), '', ['response' => 403]);
    }
    check_admin_referer('ks_support_ticket');

    $user = wp_get_current_user();
    if (get_transient('acreline_ticket_'.$user->ID)) {
        wp_safe_redirect(add_query_arg('ks_notice', 'ticket-wait', ks_settings_url('ticket')));
        exit;
    }

    $subject = isset($_POST['acreline_ticket_subject'])
        ? sanitize_text_field(wp_unslash((string) $_POST['acreline_ticket_subject']))
        : '';
    $message = isset($_POST['acreline_ticket_message'])
        ? sanitize_textarea_field(wp_unslash((string) $_POST['acreline_ticket_message']))
        : '';
    $subject = mb_substr($subject, 0, 140);
    $message = mb_substr($message, 0, 5000);
    if ($subject === '' || $message === '' || ! is_email($user->user_email)) {
        wp_safe_redirect(add_query_arg('ks_notice', 'ticket-invalid', ks_settings_url('ticket')));
        exit;
    }

    $body = $message."\n\n---\n".ks_support_report();
    $replyName = str_replace(["\r", "\n"], '', (string) $user->display_name);
    $sent = wp_mail(
        ks_support_email(),
        '[Acreline] '.$subject,
        $body,
        ['Reply-To: '.$replyName.' <'.$user->user_email.'>']
    );
    if ($sent) {
        set_transient('acreline_ticket_'.$user->ID, '1', MINUTE_IN_SECONDS);
    }
    wp_safe_redirect(add_query_arg('ks_notice', $sent ? 'ticket-sent' : 'ticket-failed', ks_settings_url('ticket')));
    exit;
});

function ks_redirect_legacy_support(): void
{
    wp_safe_redirect(ks_settings_url('support'));
    exit;
}

function ks_redirect_legacy_setup(): void
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which wizard step to reopen.
    $step = isset($_GET['step']) ? sanitize_key(wp_unslash((string) $_GET['step'])) : '';
    $url = ks_settings_url('setup');
    if (in_array($step, ks_wizard_steps(), true)) {
        $url = add_query_arg('step', $step, $url);
    }
    wp_safe_redirect($url);
    exit;
}

add_action('admin_menu', function (): void {
    add_theme_page(
        __('Support', 'acreline'),
        __('Support', 'acreline'),
        'edit_theme_options',
        'acreline-support',
        __NAMESPACE__.'\\ks_redirect_legacy_support'
    );
    add_theme_page(
        __('Office setup', 'acreline'),
        __('Office setup', 'acreline'),
        'edit_theme_options',
        KS_WIZARD_PAGE,
        __NAMESPACE__.'\\ks_redirect_legacy_setup'
    );
    remove_submenu_page('themes.php', 'acreline-support');
    remove_submenu_page('themes.php', KS_WIZARD_PAGE);
});

add_action('load-appearance_page_acreline-support', __NAMESPACE__.'\\ks_redirect_legacy_support');
add_action('load-appearance_page_keystone-setup', __NAMESPACE__.'\\ks_redirect_legacy_setup');

add_action('admin_enqueue_scripts', function (string $hook): void {
    if ($hook !== 'appearance_page_acreline-settings') {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which tab is open.
    $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash((string) $_GET['tab'])) : '';
    if ($tab !== 'support') {
        return;
    }
    $path = get_theme_file_path('resources/js/admin-support.js');
    wp_enqueue_script(
        'acreline-support',
        get_theme_file_uri('resources/js/admin-support.js'),
        [],
        is_readable($path) ? (string) filemtime($path) : '1',
        true
    );
    wp_localize_script('acreline-support', 'acrelineSupport', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ks_support'),
        'loading' => __('Loading…', 'acreline'),
        'overview' => __('Support', 'acreline'),
    ]);
});

add_filter('admin_title', function (string $adminTitle): string {
    global $plugin_page;
    if ($plugin_page !== 'acreline-settings') {
        return $adminTitle;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which tab is open.
    $tab = isset($_GET['tab']) ? sanitize_key(wp_unslash((string) $_GET['tab'])) : 'general';
    if ($tab === 'ticket') {
        $label = __('Create a ticket', 'acreline');
    } elseif ($tab === 'support') {
        $topic = ks_support_current_topic();
        $topics = $topic === '' ? [] : ks_docs_saved_topics();
        $label = isset($topics[$topic]) ? (string) $topics[$topic]['title'] : __('Support', 'acreline');
    } elseif ($tab === 'setup') {
        $label = __('Office setup', 'acreline');
    } else {
        return $adminTitle;
    }

    return $label.' ‹ '.$adminTitle;
});
