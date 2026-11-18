<?php

/**
 * Guides for the Support section of Theme Settings, read from the public docs repository.
 *
 * The topic list comes from the README guide table. Each guide is fetched when an
 * administrator opens it, converted to safe HTML here, and kept for a few hours.
 * If GitHub cannot be reached, the last good copy is shown.
 *
 * Nothing is sent about the site: each request is a plain GET for a public file.
 * Turn it off with `add_filter('acreline/support_remote_docs', '__return_false')`
 * or define ACRELINE_DISABLE_REMOTE_DOCS.
 */

namespace App;

function ks_docs_enabled(): bool
{
    if (defined('ACRELINE_DISABLE_REMOTE_DOCS') && ACRELINE_DISABLE_REMOTE_DOCS) {
        return false;
    }

    return (bool) apply_filters('acreline/support_remote_docs', true);
}

function ks_docs_repo(): string
{
    $repo = (string) apply_filters('acreline/support_docs_repo', 'matthummel-pa/wp-acreline-docs');

    return (preg_match('#^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$#', $repo) && ! str_contains($repo, '..'))
        ? $repo
        : 'matthummel-pa/wp-acreline-docs';
}

function ks_docs_branch(): string
{
    $branch = (string) apply_filters('acreline/support_docs_branch', 'main');

    return (preg_match('#^[A-Za-z0-9_./-]+$#', $branch) && ! str_contains($branch, '..'))
        ? $branch
        : 'main';
}

function ks_docs_ttl(): int
{
    return max(5 * MINUTE_IN_SECONDS, (int) apply_filters('acreline/support_docs_ttl', 6 * HOUR_IN_SECONDS));
}

function ks_docs_web_url(string $file = ''): string
{
    $base = 'https://github.com/'.ks_docs_repo();

    return $file === '' ? $base : $base.'/blob/'.ks_docs_branch().'/'.rawurlencode($file);
}

/**
 * @return string|\WP_Error
 */
function ks_docs_http(string $url, int $maxBytes = 120000, bool $backoff = true)
{
    if ($backoff && get_transient('acreline_docs_backoff')) {
        return new \WP_Error('acreline_docs_backoff', 'Recently failed');
    }

    $response = wp_remote_get($url, [
        'timeout' => 4,
        'redirection' => 0,
        'reject_unsafe_urls' => true,
        'limit_response_size' => $maxBytes + 1,
        'user-agent' => 'Acreline/'.(wp_get_theme()->get('Version') ?: '0'),
        'headers' => ['Accept' => 'text/plain'],
    ]);

    if (is_wp_error($response)) {
        if ($backoff) {
            set_transient('acreline_docs_backoff', '1', 10 * MINUTE_IN_SECONDS);
        }

        return $response;
    }

    $code = (int) wp_remote_retrieve_response_code($response);
    if ($code !== 200) {
        if ($backoff) {
            set_transient('acreline_docs_backoff', '1', 10 * MINUTE_IN_SECONDS);
        }

        return new \WP_Error('acreline_docs_http', sprintf('HTTP %d', $code));
    }

    if ($backoff) {
        delete_transient('acreline_docs_backoff');
    }

    $body = (string) wp_remote_retrieve_body($response);
    if (strlen($body) > $maxBytes) {
        return new \WP_Error('acreline_docs_size', 'Too large');
    }

    return $body;
}

/**
 * @return array<string, mixed>
 */
function ks_docs_index_saved(): array
{
    $saved = get_option('acreline_docs_index', []);

    return is_array($saved) ? $saved : [];
}

/**
 * @param  array<string, mixed>  $index
 */
function ks_docs_index_save(array $index): void
{
    update_option('acreline_docs_index', $index, false);
}

/**
 * @return array<string, mixed>
 */
function ks_docs_page_saved(string $slug): array
{
    $saved = get_option('acreline_docs_page_'.sanitize_key($slug), []);

    return is_array($saved) ? $saved : [];
}

/**
 * @param  array<string, mixed>  $page
 */
function ks_docs_page_save(string $slug, array $page): void
{
    update_option('acreline_docs_page_'.sanitize_key($slug), $page, false);
}

function ks_docs_pages_forget(): void
{
    $known = ks_docs_index_saved();
    $topics = is_array($known['topics'] ?? null) ? $known['topics'] : [];
    foreach (array_keys($topics) as $slug) {
        delete_option('acreline_docs_page_'.sanitize_key((string) $slug));
    }
}

function ks_support_topic_url(string $slug = ''): string
{
    $url = ks_settings_url('support');

    return $slug === '' ? $url : add_query_arg('topic', $slug, $url);
}

/**
 * @return array<string, array{title: string, summary: string}>
 */
function ks_docs_parse_index(string $readme): array
{
    $topics = [];
    foreach (explode("\n", str_replace("\r", '', $readme)) as $line) {
        if (strlen($line) > 600 || ! preg_match('/^\|\s*\[([^\]]{1,80})\]\(([a-z0-9-]{1,60})\.md\)\s*\|\s*(.*?)\s*\|\s*$/', $line, $m)) {
            continue;
        }
        $slug = $m[2];
        if (in_array($slug, ['readme', 'support'], true) || isset($topics[$slug])) {
            continue;
        }
        $summary = preg_replace('/\[([^\]]*)\]\([^)]*\)/', '$1', $m[3]);
        $topics[$slug] = [
            'title' => wp_strip_all_tags($m[1]),
            'summary' => wp_strip_all_tags(is_string($summary) ? $summary : $m[3]),
        ];
    }

    return $topics;
}

/**
 * @return array<string, array{title: string, summary: string}>
 */
function ks_docs_saved_topics(): array
{
    if (! ks_docs_enabled()) {
        return [];
    }
    $saved = ks_docs_index_saved();

    return (isset($saved['topics']) && is_array($saved['topics'])) ? $saved['topics'] : [];
}

/**
 * @return array{topics: array<string, array{title: string, summary: string}>, time: int, stale: bool}
 */
function ks_docs_index(bool $force = false): array
{
    $saved = ks_docs_index_saved();
    $have = isset($saved['topics']) && is_array($saved['topics']) && $saved['topics'];
    $time = (int) ($saved['time'] ?? 0);

    if (! ks_docs_enabled()) {
        return ['topics' => [], 'time' => 0, 'stale' => false];
    }
    if ($have && ! $force && (time() - $time) < ks_docs_ttl()) {
        return ['topics' => $saved['topics'], 'time' => $time, 'stale' => false];
    }

    $readme = ks_docs_http('https://raw.githubusercontent.com/'.ks_docs_repo().'/'.ks_docs_branch().'/README.md');
    $topics = is_wp_error($readme) ? [] : ks_docs_parse_index($readme);
    if ($topics === []) {
        return [
            'topics' => $have ? $saved['topics'] : [],
            'time' => $time,
            'stale' => true,
        ];
    }

    $topics = array_slice($topics, 0, 40, true);
    foreach (array_diff(array_keys($have ? $saved['topics'] : []), array_keys($topics)) as $gone) {
        delete_option('acreline_docs_page_'.sanitize_key((string) $gone));
    }
    ks_docs_index_save(['time' => time(), 'topics' => $topics]);

    return ['topics' => $topics, 'time' => time(), 'stale' => false];
}

/**
 * @return array{title: string, html: string, time: int, stale: bool, file: string}|\WP_Error
 */
function ks_docs_page(string $slug, bool $force = false)
{
    $slug = sanitize_key($slug);
    $index = ks_docs_index();
    $topics = $index['topics'];

    if (! ks_docs_enabled()) {
        return new \WP_Error('acreline_docs_off', __('Guides from the documentation site are turned off on this site.', 'acreline'));
    }
    if ($slug === '' || ! isset($topics[$slug])) {
        return new \WP_Error('acreline_docs_unknown', __('That guide was not found.', 'acreline'));
    }

    $saved = ks_docs_page_saved($slug);
    $have = isset($saved['html']) && is_string($saved['html']) && $saved['html'] !== '';
    $time = (int) ($saved['time'] ?? 0);
    $file = $slug.'.md';

    if ($have && ! $force && (time() - $time) < ks_docs_ttl()) {
        return [
            'title' => (string) ($saved['title'] ?? $topics[$slug]['title']),
            'html' => ks_docs_kses((string) $saved['html']),
            'time' => $time,
            'stale' => false,
            'file' => $file,
        ];
    }

    $markdown = ks_docs_http('https://raw.githubusercontent.com/'.ks_docs_repo().'/'.ks_docs_branch().'/'.$file);
    $rendered = is_wp_error($markdown) ? null : ks_docs_markdown($markdown);
    if ($rendered !== null && (trim(wp_strip_all_tags($rendered['html'])) === '' || strlen($rendered['html']) > 250000)) {
        $markdown = new \WP_Error('acreline_docs_render', 'The guide could not be converted');
    }
    if (is_wp_error($markdown) || $rendered === null) {
        if ($have) {
            return [
                'title' => (string) ($saved['title'] ?? $topics[$slug]['title']),
                'html' => ks_docs_kses((string) $saved['html']),
                'time' => $time,
                'stale' => true,
                'file' => $file,
            ];
        }

        return new \WP_Error('acreline_docs_fetch', __('The guide could not be loaded right now. Check your connection and try again.', 'acreline'));
    }

    $title = $rendered['title'] !== '' ? $rendered['title'] : $topics[$slug]['title'];
    ks_docs_page_save($slug, ['time' => time(), 'title' => $title, 'html' => $rendered['html']]);

    return [
        'title' => $title,
        'html' => $rendered['html'],
        'time' => time(),
        'stale' => false,
        'file' => $file,
    ];
}

/**
 * @return array<string, array<string, bool>>
 */
function ks_docs_allowed_html(): array
{
    $heading = ['id' => true, 'class' => true];

    return [
        'h2' => $heading,
        'h3' => $heading,
        'h4' => $heading,
        'p' => ['class' => true],
        'ul' => ['class' => true],
        'ol' => ['class' => true, 'start' => true],
        'li' => ['class' => true],
        'a' => [
            'href' => true,
            'class' => true,
            'rel' => true,
            'target' => true,
            'data-acreline-topic' => true,
        ],
        'strong' => [],
        'em' => [],
        'code' => [],
        'pre' => ['class' => true, 'tabindex' => true],
        'blockquote' => [],
        'hr' => [],
        'br' => [],
        'div' => ['class' => true, 'tabindex' => true],
        'table' => ['class' => true],
        'thead' => [],
        'tbody' => [],
        'tr' => [],
        'th' => ['scope' => true],
        'td' => [],
    ];
}

function ks_docs_kses(string $html): string
{
    return wp_kses($html, ks_docs_allowed_html(), ['http', 'https', 'mailto']);
}

function ks_docs_anchor(string $text): string
{
    $text = strtolower(trim((string) preg_replace('/[*_`]/', '', wp_strip_all_tags($text))));
    $text = (string) preg_replace('/[^\p{L}\p{N}\s_-]/u', '', $text);
    $text = trim((string) preg_replace('/\s/u', '-', $text), '-');

    return $text;
}

function ks_docs_link(string $text, string $url): string
{
    $url = trim(html_entity_decode($url, ENT_QUOTES, 'UTF-8'));

    if (preg_match('/^#([^\s]{1,120})$/', $url, $m)) {
        return '<a href="#docs-'.esc_attr(ks_docs_anchor($m[1])).'" class="cobble-docs-anchor">'.$text.'</a>';
    }

    if (preg_match('#^(?:\./)?([a-z0-9-]{1,60})\.md(?:\#([^\s]{1,120}))?$#i', $url, $m)) {
        $slug = strtolower($m[1]);
        $slug = in_array($slug, ['readme', 'support'], true) ? '' : $slug;
        $href = ks_support_topic_url($slug).(isset($m[2]) ? '#docs-'.ks_docs_anchor($m[2]) : '');

        return '<a href="'.esc_url($href).'" class="cobble-docs-internal" data-acreline-topic="'.esc_attr($slug).'">'.$text.'</a>';
    }

    if (preg_match('#^https?://[^\s<>"\']+$#i', $url)) {
        $host = preg_replace('/^www\./i', '', (string) wp_parse_url($url, PHP_URL_HOST));

        return '<a href="'.esc_url($url).'" class="cobble-docs-external" rel="noopener noreferrer" target="_blank">'.$text
            .($host !== '' ? ' <span class="cobble-docs-host">('.esc_html($host).')</span>' : '')
            .'</a>';
    }

    if (preg_match('/^mailto:[^\s<>"\']+$/i', $url)) {
        return '<a href="'.esc_url($url, ['mailto']).'">'.$text.'</a>';
    }

    return $text;
}

function ks_docs_emphasis(string $text): string
{
    $patterns = [
        '/\*\*(?=\S)(.+?)(?<=\S)\*\*/s' => '<strong>$1</strong>',
        '/(?<![\w*])\*(?=[^\s*])(.+?)(?<=[^\s*])\*(?![\w*])/s' => '<em>$1</em>',
    ];
    foreach ($patterns as $pattern => $replacement) {
        $done = preg_replace($pattern, $replacement, $text);
        $text = $done === null ? $text : $done;
    }

    return $text;
}

function ks_docs_inline(string $text): string
{
    if (strlen($text) > 6000) {
        return esc_html(str_replace("\x01", '', $text));
    }

    $stash = [];
    $hold = static function (string $html) use (&$stash): string {
        $stash[] = $html;

        return "\x01".(count($stash) - 1)."\x01";
    };

    $text = str_replace("\x01", '', $text);
    $coded = preg_replace_callback(
        '/(`+)(.+?)\1/s',
        static fn (array $m): string => $hold('<code>'.esc_html(trim($m[2])).'</code>'),
        $text
    );
    $text = esc_html(is_string($coded) ? $coded : $text);
    $text = (string) preg_replace('/!\[([^\]]*)\]\([^)]*\)/', '$1', $text);
    $linked = preg_replace_callback(
        '/\[([^\]]{1,300})\]\(\s*((?:[^()\s]|\([^()\s]*\)){1,300})\s*\)/',
        static fn (array $m): string => $hold(ks_docs_link(ks_docs_emphasis($m[1]), $m[2])),
        $text
    );
    $text = ks_docs_emphasis(is_string($linked) ? $linked : $text);

    for ($i = 0; $i < 3 && str_contains($text, "\x01"); $i++) {
        $text = (string) preg_replace_callback(
            '/\x01(\d+)\x01/',
            static fn (array $m): string => $stash[(int) $m[1]] ?? '',
            $text
        );
    }

    return $text;
}

/**
 * @return array{title: string, html: string}
 */
function ks_docs_markdown(string $markdown): array
{
    $markdown = str_replace(["\r\n", "\r"], "\n", $markdown);
    $stripped = preg_replace('/<!--.*?-->/s', '', $markdown);
    $markdown = $stripped === null ? $markdown : $stripped;
    $lines = array_map(
        static fn (string $line): string => strlen($line) > 2000 ? mb_substr($line, 0, 2000) : $line,
        explode("\n", $markdown)
    );
    $count = count($lines);
    $html = '';
    $title = '';
    $used = [];
    $i = 0;

    while ($i < $count) {
        $line = $lines[$i];
        if (trim($line) === '') {
            $i++;

            continue;
        }

        if (preg_match('/^\s{0,3}```/', $line)) {
            $code = [];
            for ($i++; $i < $count && ! preg_match('/^\s{0,3}```/', $lines[$i]); $i++) {
                $code[] = $lines[$i];
            }
            $i++;
            $html .= '<pre class="cobble-docs-code" tabindex="0"><code>'.esc_html(implode("\n", $code)).'</code></pre>';

            continue;
        }

        if (preg_match('/^\s{0,3}(#{1,6})\s+(.*?)\s*#*\s*$/', $line, $m)) {
            $i++;
            $level = strlen($m[1]);
            if ($level === 1 && $title === '') {
                $title = trim(wp_strip_all_tags((string) preg_replace('/[*_`]/', '', $m[2])));

                continue;
            }
            $tag = 'h'.min(4, max(2, $level));
            $anchor = ks_docs_anchor($m[2]);
            $anchor = $anchor !== '' ? $anchor : 'section';
            $base = $anchor;
            $n = 1;
            while (isset($used[$anchor])) {
                $anchor = $base.'-'.$n++;
            }
            $used[$anchor] = true;
            $html .= '<'.$tag.' id="docs-'.esc_attr($anchor).'">'.ks_docs_inline($m[2]).'</'.$tag.'>';

            continue;
        }

        if (preg_match('/^\s{0,3}([-*_])(\s*\1){2,}\s*$/', $line)) {
            $i++;
            $html .= '<hr>';

            continue;
        }

        if (str_contains($line, '|') && $i + 1 < $count && preg_match('/^\s*\|?\s*:?-{3,}:?\s*(\|\s*:?-{3,}:?\s*)+\|?\s*$/', $lines[$i + 1])) {
            $split = static function (string $row): array {
                $row = trim(trim($row), '|');
                $cells = preg_split('/(?<!\\\\)\|/', $row);

                return array_map(static fn (string $cell): string => trim(str_replace('\\|', '|', $cell)), is_array($cells) ? $cells : []);
            };
            $head = $split($line);
            $i += 2;
            $rows = '';
            while ($i < $count && trim($lines[$i]) !== '' && str_contains($lines[$i], '|')) {
                $rows .= '<tr>'.implode('', array_map(static fn (string $cell): string => '<td>'.ks_docs_inline($cell).'</td>', $split($lines[$i]))).'</tr>';
                $i++;
            }
            $html .= '<div class="cobble-docs-table" tabindex="0"><table><thead><tr>'
                .implode('', array_map(static fn (string $cell): string => '<th scope="col">'.ks_docs_inline($cell).'</th>', $head))
                .'</tr></thead><tbody>'.$rows.'</tbody></table></div>';

            continue;
        }

        if (preg_match('/^(\s*)([-*+]|\d+[.)])\s+(.*)$/', $line)) {
            $items = [];
            while ($i < $count && preg_match('/^(\s*)([-*+]|\d+[.)])\s+(.*)$/', $lines[$i], $m)) {
                $items[] = [
                    'ordered' => (bool) preg_match('/^\d/', $m[2]),
                    'text' => $m[3],
                ];
                $i++;
            }
            $tag = ($items[0]['ordered'] ?? false) ? 'ol' : 'ul';
            $html .= '<'.$tag.' class="cobble-docs-list">';
            foreach ($items as $item) {
                $html .= '<li>'.ks_docs_inline($item['text']).'</li>';
            }
            $html .= '</'.$tag.'>';

            continue;
        }

        $para = [trim($line)];
        for ($i++; $i < $count && trim($lines[$i]) !== '' && ! preg_match('/^(\s{0,3}#{1,6}\s|\s{0,3}```|\s{0,3}([-*+]|\d+[.)])\s+)/', $lines[$i]); $i++) {
            $para[] = trim($lines[$i]);
        }
        $html .= '<p>'.ks_docs_inline(implode(' ', $para)).'</p>';
    }

    return ['title' => $title, 'html' => ks_docs_kses($html)];
}
