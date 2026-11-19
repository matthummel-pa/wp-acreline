<?php

/**
 * Theme Desk — tickets saved on the site and emailed to support.
 */

namespace MattHummel\ThemeDesk;

use WP_Post;

final class Desk
{
    /** @var array<string, mixed>|null */
    private static ?array $config = null;

    private static bool $hooked = false;

    /**
     * @param  array<string, mixed>  $config
     */
    public static function boot(array $config): void
    {
        self::$config = $config;
        if (self::$hooked) {
            return;
        }
        self::$hooked = true;

        if (did_action('init')) {
            self::registerType();
        } else {
            add_action('init', [self::class, 'registerType']);
        }
        add_action('admin_post_theme_desk_submit', [self::class, 'submit']);
        add_action('admin_post_theme_desk_resend', [self::class, 'resend']);
        add_action('admin_post_theme_desk_delete', [self::class, 'delete']);
        add_action('admin_init', [self::class, 'schedulePrune']);
        add_action('theme_desk_prune', [self::class, 'prune']);
        add_action('admin_enqueue_scripts', [self::class, 'enqueue']);
        add_filter('wp_privacy_personal_data_exporters', [self::class, 'registerExporter']);
        add_filter('wp_privacy_personal_data_erasers', [self::class, 'registerEraser']);
    }

    public static function registerType(): void
    {
        register_post_type('theme_desk_ticket', [
            'labels' => [
                'name' => __('Support tickets', 'theme-desk'),
                'singular_name' => __('Support ticket', 'theme-desk'),
            ],
            'public' => false,
            'show_ui' => false,
            'show_in_rest' => false,
            'can_export' => false,
            'exclude_from_search' => true,
            'has_archive' => false,
            'rewrite' => false,
            'query_var' => false,
            'supports' => ['title'],
            'delete_with_user' => false,
            'capability_type' => 'post',
        ]);
    }

    public static function render(): void
    {
        Screen::render();
    }

    public static function product(): string
    {
        $product = self::setting('product');
        $product = is_string($product) ? trim($product) : '';

        return $product !== '' ? $product : 'Theme';
    }

    public static function prefix(): string
    {
        $raw = strtoupper((string) self::setting('prefix'));
        $clean = preg_replace('/[^A-Z]/', '', $raw);
        $prefix = is_string($clean) ? substr($clean, 0, 4) : '';

        return strlen($prefix) >= 2 ? $prefix : 'TD';
    }

    public static function email(): string
    {
        $email = self::valueOf(self::setting('email'));
        $email = sanitize_email((string) apply_filters('theme_desk/email', $email));
        if (is_email($email)) {
            return $email;
        }
        $admin = sanitize_email((string) get_option('admin_email'));

        return is_email($admin) ? $admin : '';
    }

    public static function report(): string
    {
        $report = self::setting('report');
        if (! is_callable($report)) {
            return '';
        }
        $text = $report();

        return is_string($text) ? $text : '';
    }

    /**
     * @return array<string, string>
     */
    public static function categories(): array
    {
        $categories = [
            'question' => __('A question about how something works', 'theme-desk'),
            'bug' => __('Something is not working', 'theme-desk'),
            'install' => __('Installing or updating', 'theme-desk'),
            'licence' => __('My licence or account', 'theme-desk'),
            'feature' => __('An idea or feature request', 'theme-desk'),
            'other' => __('Something else', 'theme-desk'),
        ];

        return array_merge($categories, self::stringMap('categories'));
    }

    /**
     * @return array<string, string>
     */
    public static function priorities(): array
    {
        $priorities = [
            'low' => __('Low: when you get a chance', 'theme-desk'),
            'normal' => __('Normal', 'theme-desk'),
            'high' => __('High: it is getting in the way of the business', 'theme-desk'),
            'urgent' => __('Urgent: the site is down or visitors cannot use it', 'theme-desk'),
        ];

        return array_merge($priorities, self::stringMap('priorities'));
    }

    /**
     * @return array<int, WP_Post>
     */
    public static function tickets(): array
    {
        return get_posts([
            'post_type' => 'theme_desk_ticket',
            'post_status' => 'any',
            'numberposts' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
    }

    public static function subject(WP_Post $ticket): string
    {
        $subject = (string) get_post_meta($ticket->ID, 'theme_desk_subject', true);

        return $subject !== '' ? $subject : $ticket->post_title;
    }

    public static function message(WP_Post $ticket): string
    {
        $message = (string) get_post_meta($ticket->ID, 'theme_desk_message', true);

        return $message !== '' ? $message : $ticket->post_content;
    }

    public static function packageChangelog(): string
    {
        return self::readRelative('CHANGELOG.md');
    }

    public static function supportNote(): string
    {
        return self::readRelative('docs/support.md');
    }

    public static function themeChangelog(): string
    {
        $path = self::setting('changelog');
        if (! is_string($path) || ! is_readable($path)) {
            return '';
        }
        $text = file_get_contents($path); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- the theme's own changelog path.

        return is_string($text) ? $text : '';
    }

    public static function latestSection(string $markdown): string
    {
        $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
        if (! preg_match('/^## .+$/m', $markdown, $match, PREG_OFFSET_CAPTURE)) {
            return trim($markdown);
        }
        $start = (int) $match[0][1];
        $rest = substr($markdown, $start);
        $next = preg_match('/\n## /', $rest, $end, PREG_OFFSET_CAPTURE, 1);
        if ($next === 1) {
            $rest = substr($rest, 0, (int) $end[0][1]);
        }

        return trim($rest);
    }

    public static function css(): string
    {
        $path = dirname(__DIR__).'/assets/desk.css';
        if (! is_readable($path)) {
            return '';
        }
        $css = file_get_contents($path); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- this package's own stylesheet.

        return is_string($css) ? $css : '';
    }

    public static function enqueue(string $hook): void
    {
        if (! self::onScreen($hook)) {
            return;
        }
        wp_register_style('theme-desk', false, [], '1.0.0');
        wp_enqueue_style('theme-desk');
        wp_add_inline_style('theme-desk', self::css());
        wp_register_script('theme-desk', false, [], '1.0.0', true);
        wp_enqueue_script('theme-desk');
        wp_add_inline_script('theme-desk', '(function () { var box = document.getElementById("theme-desk-notice"); if (box) { box.focus(); } }());');
    }

    public static function submit(): void
    {
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You are not allowed to do that.', 'theme-desk'), '', ['response' => 403]);
        }
        check_admin_referer('theme_desk_submit');

        $userId = get_current_user_id();
        $data = self::posted();
        $problems = self::problems($data);
        if ($problems !== []) {
            self::saveDraft($userId, $data, $problems);
            self::redirect('ticket-invalid');
        }

        $limit = self::throttled($userId);
        if ($limit !== '') {
            self::saveDraft($userId, $data, []);
            self::redirect($limit === 'wait' ? 'ticket-wait' : 'ticket-hour');
        }
        if (! self::lock()) {
            self::saveDraft($userId, $data, []);
            self::redirect('ticket-wait');
        }

        $ticketId = wp_insert_post([
            'post_type' => 'theme_desk_ticket',
            'post_status' => 'private',
            'post_title' => wp_slash(wp_strip_all_tags($data['subject'])),
            'post_content' => '',
            'post_author' => $userId,
        ], true);
        if (is_wp_error($ticketId)) {
            self::unlock();
            self::saveDraft($userId, $data, []);
            self::redirect('ticket-error');
        }

        $reference = self::reference();
        foreach ([
            'theme_desk_ref' => $reference,
            'theme_desk_subject' => $data['subject'],
            'theme_desk_message' => $data['message'],
            'theme_desk_name' => $data['name'],
            'theme_desk_email' => $data['email'],
            'theme_desk_category' => $data['category'],
            'theme_desk_priority' => $data['priority'],
            'theme_desk_page' => $data['page'],
            'theme_desk_report' => $data['report'] ? '1' : '0',
            'theme_desk_copy' => $data['copy'] ? '1' : '0',
            'theme_desk_status' => 'failed',
        ] as $key => $value) {
            update_post_meta($ticketId, $key, wp_slash($value));
        }
        self::noteSent($userId);
        delete_transient('theme_desk_draft_'.$userId);
        $sent = self::send($ticketId);
        self::unlock();
        self::redirect($sent ? 'ticket-sent' : 'ticket-failed', ['ticket' => $reference]);
    }

    public static function resend(): void
    {
        $ticketId = isset($_GET['ticket_id']) ? absint(wp_unslash((string) $_GET['ticket_id'])) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the nonce is checked next.
        check_admin_referer('theme_desk_resend_'.$ticketId);
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You are not allowed to do that.', 'theme-desk'), '', ['response' => 403]);
        }
        $ticket = get_post($ticketId);
        if (! $ticket instanceof WP_Post || $ticket->post_type !== 'theme_desk_ticket') {
            self::redirect('ticket-error');
        }
        $reference = (string) get_post_meta($ticketId, 'theme_desk_ref', true);
        if ((string) get_post_meta($ticketId, 'theme_desk_status', true) === 'sent') {
            self::redirect('ticket-sent', ['ticket' => $reference]);
        }
        $limit = self::throttled(get_current_user_id());
        if ($limit !== '') {
            self::redirect($limit === 'wait' ? 'ticket-wait' : 'ticket-hour');
        }
        if (! self::lock()) {
            self::redirect('ticket-wait');
        }
        self::noteSent(get_current_user_id());
        $sent = self::send($ticketId);
        self::unlock();
        self::redirect($sent ? 'ticket-sent' : 'ticket-failed', ['ticket' => $reference]);
    }

    public static function delete(): void
    {
        $ticketId = isset($_GET['ticket_id']) ? absint(wp_unslash((string) $_GET['ticket_id'])) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the nonce is checked next.
        check_admin_referer('theme_desk_delete_'.$ticketId);
        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('You are not allowed to do that.', 'theme-desk'), '', ['response' => 403]);
        }
        $ticket = get_post($ticketId);
        if ($ticket instanceof WP_Post && $ticket->post_type === 'theme_desk_ticket') {
            wp_delete_post($ticketId, true);
        }
        self::redirect('ticket-removed');
    }

    public static function schedulePrune(): void
    {
        if (! wp_next_scheduled('theme_desk_prune')) {
            wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'theme_desk_prune');
        }
    }

    public static function prune(): void
    {
        $months = (int) apply_filters('theme_desk/keep_months', 12);
        if ($months < 1) {
            return;
        }
        $ids = get_posts([
            'post_type' => 'theme_desk_ticket',
            'post_status' => 'any',
            'posts_per_page' => 100,
            'fields' => 'ids',
            'date_query' => [
                ['before' => $months.' months ago'],
            ],
        ]);
        foreach ($ids as $id) {
            if (get_post_type((int) $id) === 'theme_desk_ticket') {
                wp_delete_post((int) $id, true);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $exporters
     * @return array<string, mixed>
     */
    public static function registerExporter(array $exporters): array
    {
        $exporters['theme-desk'] = [
            'exporter_friendly_name' => __('Support tickets', 'theme-desk'),
            'callback' => [self::class, 'exportPersonalData'],
        ];

        return $exporters;
    }

    /**
     * @return array{data: array<int, array<string, mixed>>, done: bool}
     */
    public static function exportPersonalData(string $email, int $page = 1): array
    {
        $data = [];
        $ids = self::idsForEmail($email, $page);
        foreach ($ids as $id) {
            $ticket = get_post($id);
            $data[] = [
                'group_id' => 'theme-desk',
                'group_label' => __('Support tickets', 'theme-desk'),
                'item_id' => 'theme-desk-'.$id,
                'data' => [
                    ['name' => __('Reference', 'theme-desk'), 'value' => (string) get_post_meta($id, 'theme_desk_ref', true)],
                    ['name' => __('Name', 'theme-desk'), 'value' => (string) get_post_meta($id, 'theme_desk_name', true)],
                    ['name' => __('Subject', 'theme-desk'), 'value' => $ticket instanceof WP_Post ? self::subject($ticket) : ''],
                    ['name' => __('Message', 'theme-desk'), 'value' => $ticket instanceof WP_Post ? self::message($ticket) : ''],
                    ['name' => __('Created', 'theme-desk'), 'value' => (string) get_the_date('Y-m-d H:i', $id)],
                ],
            ];
        }

        return [
            'data' => $data,
            'done' => count($ids) < 100,
        ];
    }

    /**
     * @param  array<string, mixed>  $erasers
     * @return array<string, mixed>
     */
    public static function registerEraser(array $erasers): array
    {
        $erasers['theme-desk'] = [
            'eraser_friendly_name' => __('Support tickets', 'theme-desk'),
            'callback' => [self::class, 'erasePersonalData'],
        ];

        return $erasers;
    }

    /**
     * @return array{items_removed: bool, items_retained: bool, messages: array<int, string>, done: bool}
     */
    public static function erasePersonalData(string $email): array
    {
        $ids = self::idsForEmail($email);
        foreach ($ids as $id) {
            wp_delete_post($id, true);
        }

        return [
            'items_removed' => $ids !== [],
            'items_retained' => false,
            'messages' => [],
            'done' => count($ids) < 100,
        ];
    }

    /**
     * @return array{data: array<string, mixed>, problems: array<string, string>}|null
     */
    public static function draft(int $userId): ?array
    {
        $draft = get_transient('theme_desk_draft_'.$userId);
        if (! is_array($draft) || ! is_array($draft['data'] ?? null)) {
            return null;
        }

        return [
            'data' => $draft['data'],
            'problems' => is_array($draft['problems'] ?? null) ? self::problemMap($draft['problems']) : [],
        ];
    }

    public static function forgetDraft(int $userId): void
    {
        delete_transient('theme_desk_draft_'.$userId);
    }

    public static function referenceOk(string $reference): string
    {
        $pattern = '/^'.preg_quote(self::prefix(), '/').'-\d{6}-[A-Z0-9]{4}$/';

        return preg_match($pattern, $reference) === 1 ? $reference : '';
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private static function redirect(string $notice, array $extra = []): never
    {
        $args = array_merge(['theme_desk_notice' => $notice], $extra);
        wp_safe_redirect(add_query_arg($args, self::redirectUrl()).'#theme-desk-top');
        exit;
    }

    private static function redirectUrl(): string
    {
        $redirect = self::setting('redirect');
        if (is_callable($redirect)) {
            $url = $redirect();
            if (is_string($url) && $url !== '') {
                return $url;
            }
        }

        return admin_url();
    }

    /**
     * @return array{name: string, email: string, subject: string, category: string, priority: string, page: string, message: string, report: bool, copy: bool}
     */
    private static function posted(): array
    {
        $categories = self::categories();
        $priorities = self::priorities();
        $email = trim(sanitize_text_field(self::input('theme_desk_email')));
        $email = is_email($email) ? sanitize_email($email) : '';
        $category = sanitize_key(self::input('theme_desk_category'));
        $priority = sanitize_key(self::input('theme_desk_priority'));

        return [
            'name' => mb_substr(self::headerSafe(self::plain(self::input('theme_desk_name'), 80)), 0, 80),
            'email' => $email,
            'subject' => self::plain(self::input('theme_desk_subject'), 150),
            'category' => isset($categories[$category]) ? $category : 'question',
            'priority' => isset($priorities[$priority]) ? $priority : 'normal',
            'page' => mb_substr(esc_url_raw(self::input('theme_desk_page'), ['http', 'https']), 0, 300),
            'message' => self::plain(self::input('theme_desk_message'), 5000, true),
            'report' => self::input('theme_desk_report') !== '',
            'copy' => self::input('theme_desk_copy') !== '',
        ];
    }

    /**
     * @param  array{name: string, email: string, subject: string, message: string}  $data
     * @return array<string, string>
     */
    private static function problems(array $data): array
    {
        $problems = [];
        if ($data['name'] === '') {
            $problems['name'] = __('Please enter your name.', 'theme-desk');
        }
        if (! is_email($data['email'])) {
            $problems['email'] = __('Please enter an email address we can reply to.', 'theme-desk');
        }
        if ($data['subject'] === '') {
            $problems['subject'] = __('Please add a short subject.', 'theme-desk');
        }
        if (mb_strlen($data['message']) < 15) {
            $problems['message'] = __('Please tell us a little more: what you did, what you expected, and what happened.', 'theme-desk');
        }

        return $problems;
    }

    private static function send(int $ticketId): bool
    {
        $ticket = get_post($ticketId);
        if (! $ticket instanceof WP_Post || $ticket->post_type !== 'theme_desk_ticket') {
            return false;
        }
        $reference = (string) get_post_meta($ticket->ID, 'theme_desk_ref', true);
        $name = self::headerSafe((string) get_post_meta($ticket->ID, 'theme_desk_name', true));
        $email = trim((string) get_post_meta($ticket->ID, 'theme_desk_email', true));
        $email = is_email($email) ? $email : '';
        $subject = sprintf('[%1$s %2$s] %3$s', self::product(), $reference, self::headerSafe(self::subject($ticket)));
        $headers = ['Content-Type: text/plain; charset=UTF-8'];
        if ($email !== '') {
            $headers[] = 'Reply-To: '.($name !== '' ? '"'.$name.'" ' : '').'<'.$email.'>';
        }
        $sent = self::mail(self::email(), $subject, self::emailBody($ticket), $headers);
        update_post_meta($ticket->ID, 'theme_desk_status', $sent ? 'sent' : 'failed');
        update_post_meta($ticket->ID, 'theme_desk_tried', time());

        $author = get_userdata((int) $ticket->post_author);
        $copyTo = ($author instanceof \WP_User && is_email($author->user_email)) ? $author->user_email : '';
        $wantsCopy = (bool) get_post_meta($ticket->ID, 'theme_desk_copy', true);
        if ($sent && $wantsCopy && $copyTo !== '' && ! get_post_meta($ticket->ID, 'theme_desk_copied', true)) {
            $confirm = sprintf(
                /* translators: 1: sender name, 2: ticket reference, 3: support email, 4: subject, 5: message. */
                __("Hello %1\$s,\n\nWe received your support ticket %2\$s. Replies come from %3\$s. Here is what you sent:\n\n%4\$s\n\n%5\$s\n", 'theme-desk'),
                $name,
                $reference,
                self::email(),
                self::subject($ticket),
                self::message($ticket)
            );
            $confirmSubject = sprintf(
                /* translators: 1: product name, 2: ticket reference. */
                __('[%1$s %2$s] We received your ticket', 'theme-desk'),
                self::product(),
                $reference
            );
            if (self::mail($copyTo, self::headerSafe($confirmSubject), $confirm, ['Content-Type: text/plain; charset=UTF-8'])) {
                update_post_meta($ticket->ID, 'theme_desk_copied', '1');
            }
        }

        return $sent;
    }

    private static function emailBody(WP_Post $ticket): string
    {
        global $wp_version;

        $switched = function_exists('switch_to_locale') && switch_to_locale('en_US');
        $categories = self::categories();
        $priorities = self::priorities();
        $category = (string) get_post_meta($ticket->ID, 'theme_desk_category', true);
        $priority = (string) get_post_meta($ticket->ID, 'theme_desk_priority', true);
        $page = (string) get_post_meta($ticket->ID, 'theme_desk_page', true);
        $lines = [
            'Ticket:   '.(string) get_post_meta($ticket->ID, 'theme_desk_ref', true),
            'Priority: '.($priorities[$priority] ?? $priority),
            'Type:     '.($categories[$category] ?? $category),
            'From:     '.(string) get_post_meta($ticket->ID, 'theme_desk_name', true).' <'.(string) get_post_meta($ticket->ID, 'theme_desk_email', true).'>',
            'Site:     '.home_url(),
            'Product:  '.self::product(),
            'Server:   WordPress '.(string) $wp_version.' · PHP '.PHP_VERSION,
        ];
        if ($page !== '') {
            $lines[] = 'Page:     '.$page;
        }
        $lines[] = 'Sent:     '.gmdate('Y-m-d H:i').' UTC';
        $lines[] = '';
        $lines[] = 'Subject: '.self::subject($ticket);
        $lines[] = '';
        $lines[] = self::message($ticket);
        if ((bool) get_post_meta($ticket->ID, 'theme_desk_report', true)) {
            $report = self::report();
            if ($report !== '') {
                $lines[] = '';
                $lines[] = '----- System report -----';
                $lines[] = $report;
            }
        }
        $lines[] = '';
        $lines[] = '-- Sent with Theme Desk. Reply to this email to answer.';
        if ($switched) {
            restore_previous_locale();
        }

        return implode("\n", $lines);
    }

    /**
     * @param  array<int, string>  $headers
     */
    private static function mail(string $to, string $subject, string $body, array $headers): bool
    {
        if ($to === '') {
            return false;
        }
        $plain = static fn (): string => 'text/plain';
        add_filter('wp_mail_content_type', $plain, 99);
        $sent = (bool) wp_mail($to, $subject, $body, $headers);
        remove_filter('wp_mail_content_type', $plain, 99);

        return $sent;
    }

    private static function reference(): string
    {
        $prefix = self::prefix();
        for ($try = 0; $try < 8; $try++) {
            $code = strtoupper(substr(str_replace(['0', 'O', '1', 'I', 'L'], '', strtoupper(md5(wp_generate_uuid4()))), 0, 4));
            if (strlen($code) < 4) {
                continue;
            }
            $reference = $prefix.'-'.gmdate('ymd').'-'.$code;
            $taken = get_posts([
                'post_type' => 'theme_desk_ticket',
                'post_status' => 'any',
                'meta_key' => 'theme_desk_ref', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one lookup of a handful of tickets.
                'meta_value' => $reference, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
                'numberposts' => 1,
                'fields' => 'ids',
            ]);
            if ($taken === []) {
                return $reference;
            }
        }

        return $prefix.'-'.gmdate('ymd').'-'.strtoupper(substr(md5(wp_generate_uuid4()), 0, 4));
    }

    private static function input(string $key): string
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- submit() checked the nonce; each caller sanitizes.
        return (isset($_POST[$key]) && is_string($_POST[$key])) ? wp_unslash($_POST[$key]) : '';
    }

    private static function plain(string $value, int $max, bool $multiline = false): string
    {
        $value = wp_check_invalid_utf8($value);
        $stripped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);
        $value = is_string($stripped) ? $stripped : '';
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        if (! $multiline) {
            $folded = preg_replace('/\s+/', ' ', $value);
            $value = is_string($folded) ? $folded : '';
        }

        return mb_substr(trim($value), 0, $max);
    }

    private static function headerSafe(string $value): string
    {
        $clean = preg_replace('/[\r\n\t<>"]+/', ' ', wp_strip_all_tags($value));

        return trim(is_string($clean) ? $clean : '');
    }

    private static function lock(): bool
    {
        if (add_option('theme_desk_lock', (string) time(), '', false)) {
            return true;
        }
        if (time() - (int) get_option('theme_desk_lock', 0) > 30) {
            update_option('theme_desk_lock', (string) time(), false);

            return true;
        }

        return false;
    }

    private static function unlock(): void
    {
        delete_option('theme_desk_lock');
    }

    /**
     * @return array<int, int>
     */
    private static function stamps(string $key): array
    {
        $stamps = get_transient($key);
        if (! is_array($stamps)) {
            return [];
        }
        $cutoff = time() - HOUR_IN_SECONDS;
        $fresh = [];
        foreach ($stamps as $stamp) {
            $time = (int) $stamp;
            if ($time > $cutoff) {
                $fresh[] = $time;
            }
        }

        return $fresh;
    }

    private static function throttled(int $userId): string
    {
        $mine = self::stamps('theme_desk_rate_'.$userId);
        $all = self::stamps('theme_desk_rate_all');
        if (($mine !== [] && (time() - max($mine)) < 15) || ($all !== [] && (time() - max($all)) < 5)) {
            return 'wait';
        }

        return (count($mine) >= 5 || count($all) >= 10) ? 'hour' : '';
    }

    private static function noteSent(int $userId): void
    {
        foreach (['theme_desk_rate_'.$userId, 'theme_desk_rate_all'] as $key) {
            $stamps = self::stamps($key);
            $stamps[] = time();
            set_transient($key, $stamps, HOUR_IN_SECONDS);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $problems
     */
    private static function saveDraft(int $userId, array $data, array $problems): void
    {
        set_transient('theme_desk_draft_'.$userId, [
            'data' => $data,
            'problems' => $problems,
        ], 10 * MINUTE_IN_SECONDS);
    }

    /**
     * @return array<int, int>
     */
    private static function idsForEmail(string $email, int $page = 1): array
    {
        $ids = get_posts([
            'post_type' => 'theme_desk_ticket',
            'post_status' => 'any',
            'posts_per_page' => 100,
            'paged' => max(1, $page),
            'fields' => 'ids',
            'meta_query' => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- privacy requests are rare.
                [
                    'key' => 'theme_desk_email',
                    'value' => sanitize_email($email),
                ],
            ],
        ]);
        $clean = [];
        foreach ($ids as $id) {
            $clean[] = (int) $id;
        }

        return $clean;
    }

    private static function setting(string $key): mixed
    {
        if (! is_array(self::$config)) {
            return null;
        }

        return self::$config[$key] ?? null;
    }

    private static function valueOf(mixed $value): string
    {
        if (is_callable($value)) {
            $value = $value();
        }

        return is_string($value) ? $value : '';
    }

    /**
     * @return array<string, string>
     */
    private static function stringMap(string $key): array
    {
        $map = self::setting($key);
        if (! is_array($map)) {
            return [];
        }
        $clean = [];
        foreach ($map as $name => $label) {
            if (is_string($name) && is_string($label) && $name !== '') {
                $clean[sanitize_key($name)] = $label;
            }
        }

        return $clean;
    }

    /**
     * @param  array<mixed>  $problems
     * @return array<string, string>
     */
    private static function problemMap(array $problems): array
    {
        $clean = [];
        foreach ($problems as $key => $problem) {
            if (is_string($key) && is_string($problem)) {
                $clean[$key] = $problem;
            }
        }

        return $clean;
    }

    private static function readRelative(string $path): string
    {
        $full = dirname(__DIR__).'/'.$path;
        if (! is_readable($full)) {
            return '';
        }
        $text = file_get_contents($full); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a file shipped in this package.

        return is_string($text) ? $text : '';
    }

    private static function onScreen(string $hook): bool
    {
        $screen = self::setting('screen');
        if (! is_array($screen)) {
            return false;
        }
        $expected = $screen['hook'] ?? '';
        if (! is_string($expected) || $hook !== $expected) {
            return false;
        }
        $param = is_string($screen['param'] ?? null) ? $screen['param'] : 'tab';
        $value = is_string($screen['value'] ?? null) ? $screen['value'] : 'ticket';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which admin tab is open.
        $current = isset($_GET[$param]) ? sanitize_key(wp_unslash((string) $_GET[$param])) : '';

        return $current === $value;
    }
}
