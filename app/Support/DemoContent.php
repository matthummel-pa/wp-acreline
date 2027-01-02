<?php

namespace App\Support;

/**
 * One-time demo content for a fresh WordPress install of this theme.
 */
class DemoContent
{
    public const OPTION = 'ks_demo_content_v1';

    public const LOCK = 'ks_demo_content_lock';

    public static function isComplete(): bool
    {
        return self::findId('page', 'home') > 0
            && self::findId('page', 'listings') > 0
            && self::findId(Catalog::LISTING, 'north-ridge-porch-colonial') > 0;
    }

    public static function maybeSeed(): void
    {
        // Seeded once already: an owner who deletes a sample listing or page should not
        // see it come back on the next request.
        if (get_option(self::OPTION)) {
            if (! get_option('ks_demo_heroes_v1') || ! get_option('ks_demo_heroes_v2')) {
                self::attachHeroImages();
                update_option('ks_demo_heroes_v1', '1');
                update_option('ks_demo_heroes_v2', '1');
            }

            return;
        }
        if (self::isComplete()) {
            update_option(self::OPTION, '1');
            if (! get_option('ks_demo_heroes_v1') || ! get_option('ks_demo_heroes_v2')) {
                self::attachHeroImages();
                update_option('ks_demo_heroes_v1', '1');
                update_option('ks_demo_heroes_v2', '1');
            }

            return;
        }
        if (function_exists('wp_installing') && wp_installing()) {
            return;
        }

        $lock = get_option(self::LOCK);
        if ($lock && (time() - (int) $lock) < 90) {
            return;
        }
        update_option(self::LOCK, (string) time(), false);

        try {
            self::seed();
            update_option(self::OPTION, '1');
            update_option('ks_demo_heroes_v1', '1');
            update_option('ks_demo_heroes_v2', '1');
        } finally {
            delete_option(self::LOCK);
        }
    }

    public static function seed(): void
    {
        self::identity();
        self::permalinks();
        self::pages();
        self::posts();
        self::retireOldSamples();
        self::cpts();
        self::menus();
        self::attachHeroImages();
        self::buildPageBlocks();
        self::cleanupDefaults();
        flush_rewrite_rules(false);
    }

    public static function identity(): void
    {
        $name = (string) get_option('blogname');
        if ($name === '' || in_array($name, ['My WordPress', 'WordPress', 'Another WordPress Site'], true)) {
            update_option('blogname', 'Acreline');
        }

        $tagline = (string) get_option('blogdescription');
        if ($tagline === '' || $tagline === 'Just another WordPress site') {
            update_option('blogdescription', 'Homes · neighborhoods · local agents');
        }
    }

    public static function menus(): void
    {
        $primary = self::ensureMenu('Primary', [
            ['title' => 'Home', 'url' => home_url('/')],
            ['title' => 'Listings', 'url' => home_url('/listings/')],
            ['title' => 'Areas', 'url' => home_url('/areas/')],
            ['title' => 'Guide', 'url' => home_url('/guide/')],
            ['title' => 'Blog', 'url' => home_url('/blog/')],
            ['title' => 'Agents', 'url' => home_url('/agents/')],
            ['title' => 'Contact', 'url' => home_url('/contact/')],
        ]);
        $footer = self::ensureMenu('Footer', [
            ['title' => 'Listings', 'url' => home_url('/listings/')],
            ['title' => 'Areas', 'url' => home_url('/areas/')],
            ['title' => 'Book a showing', 'url' => home_url('/book/')],
            ['title' => 'Buyer guide', 'url' => home_url('/guide/')],
            ['title' => 'Agents', 'url' => home_url('/agents/')],
            ['title' => 'Contact', 'url' => home_url('/contact/')],
        ]);

        $locations = get_theme_mod('nav_menu_locations');
        if (! is_array($locations)) {
            $locations = [];
        }
        if ($primary > 0) {
            $locations['primary_navigation'] = $primary;
        }
        if ($footer > 0) {
            $locations['footer_navigation'] = $footer;
        }
        set_theme_mod('nav_menu_locations', $locations);
    }

    /**
     * @param  list<array{title: string, url: string}>  $items
     */
    private static function ensureMenu(string $name, array $items): int
    {
        $existing = wp_get_nav_menu_object($name);
        if ($existing instanceof \WP_Term) {
            return (int) $existing->term_id;
        }

        $id = (int) wp_create_nav_menu($name);
        if ($id <= 0) {
            return 0;
        }

        foreach ($items as $item) {
            wp_update_nav_menu_item($id, 0, [
                'menu-item-title' => $item['title'],
                'menu-item-url' => $item['url'],
                'menu-item-status' => 'publish',
                'menu-item-type' => 'custom',
            ]);
        }

        return $id;
    }

    public static function permalinks(): void
    {
        if ((string) get_option('permalink_structure') === '') {
            update_option('permalink_structure', '/%postname%/');
        }
    }

    public static function pages(): void
    {
        $pages = [
            ['Home', 'home', 'front-page.blade.php'],
            ['Listings', 'listings', 'page-listings.blade.php'],
            ['Areas', 'areas', 'page-areas.blade.php'],
            ['Guide', 'guide', 'page-guide.blade.php'],
            ['Agents', 'agents', 'page-agents.blade.php'],
            ['Contact', 'contact', 'page-contact.blade.php'],
            ['Book a showing', 'book', 'page-book.blade.php'],
            ['Blog', 'blog', 'home.blade.php'],
        ];

        $ids = [];
        foreach ($pages as [$title, $slug, $template]) {
            $id = self::upsertPost('page', $slug, $title);
            update_post_meta($id, '_wp_page_template', $template);
            self::seedPageCopy($id);
            $ids[$slug] = $id;
        }

        update_option('show_on_front', 'page');
        update_option('page_on_front', (string) $ids['home']);
        update_option('page_for_posts', (string) $ids['blog']);
    }

    public static function posts(): void
    {
        $seed = get_template_directory().'/resources/seed';
        $posts = [
            [
                'slug' => 'book-a-home-showing',
                'title' => 'How to book a home showing',
                'excerpt' => 'A step-by-step demo of the appointment flow buyers expect on modern listing sites.',
                'file' => $seed.'/book-a-home-showing.html',
                'category' => ['name' => 'Showings', 'slug' => 'showings'],
            ],
            [
                'slug' => 'first-time-buyer-checklist',
                'title' => 'First-time buyer checklist',
                'excerpt' => 'Scannable list covering pre-approval, tour questions, inspections and offer timing.',
                'file' => $seed.'/first-time-buyer-checklist.html',
                'category' => ['name' => 'Buyers', 'slug' => 'buyers'],
            ],
            [
                'slug' => 'land-vs-home-search',
                'title' => 'House vs condo search',
                'excerpt' => 'What to filter first when shoppers are comparing houses, condos, and townhomes.',
                'file' => $seed.'/land-vs-home-search.html',
                'category' => ['name' => 'Search', 'slug' => 'search'],
            ],
            [
                'slug' => 'acreline-features-guide',
                'title' => 'What makes Acreline different: built-in tools for real estate agents',
                'excerpt' => 'Listing comparison, saved properties, mortgage calculator, market snapshot, and more — everything included, no extra plugins.',
                'file' => $seed.'/acreline-features-guide.html',
                'category' => ['name' => 'Features', 'slug' => 'features'],
            ],
        ];

        foreach ($posts as $post) {
            $id = self::upsertPost('post', $post['slug'], $post['title'], self::extractPostBody($post['file']), $post['excerpt']);
            $term = self::ensureCategory($post['category']['name'], $post['category']['slug']);
            if ($term > 0) {
                wp_set_post_terms($id, [$term], 'category');
            }
        }
    }

    public static function cpts(): void
    {
        $themeDir = get_template_directory();
        $agents = json_decode((string) file_get_contents($themeDir.'/resources/seed/agents.json'), true) ?: []; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file, not a URL.
        $agentIds = [];
        foreach ($agents as $agent) {
            if (! is_array($agent)) {
                continue;
            }
            $meta = $agent;
            unset($meta['slug'], $meta['name']);
            $agentIds[(string) $agent['slug']] = self::upsertCpt(
                Catalog::AGENT,
                (string) $agent['slug'],
                (string) $agent['name'],
                $meta,
                (string) ($agent['bio'] ?? '')
            );
        }

        $listings = json_decode((string) file_get_contents($themeDir.'/resources/seed/listings.json'), true) ?: []; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file, not a URL.
        foreach ($listings as $item) {
            if (! is_array($item)) {
                continue;
            }
            $meta = $item;
            unset($meta['slug'], $meta['title'], $meta['agent']);
            $agentSlug = (string) ($item['agent'] ?? '');
            if ($agentSlug !== '' && isset($agentIds[$agentSlug])) {
                $meta['listing_agent'] = $agentIds[$agentSlug];
            }
            self::upsertCpt(
                Catalog::LISTING,
                (string) $item['slug'],
                (string) $item['title'],
                $meta,
                (string) ($item['description'] ?? '')
            );
        }

        if (self::findId(Catalog::BOOKING, 'sample-showing-requested') === 0 && $listings !== []) {
            $first = $listings[0];
            $listingId = self::findId(Catalog::LISTING, (string) $first['slug']);
            self::upsertCpt(Catalog::BOOKING, 'sample-showing-requested', 'Alex Buyer — sample showing', [
                'listing_id' => $listingId,
                'listing_title' => (string) ($first['title'] ?? 'Sample listing'),
                'showing_date' => gmdate('Y-m-d', time() + DAY_IN_SECONDS * 3),
                'showing_time' => '10:30 AM',
                'showing_type' => 'in-person',
                'client_name' => 'Alex Buyer',
                'client_email' => 'alex@acreline-concept.test',
                'client_phone' => '(555) 010-0199',
                'notes' => 'Seeded sample request so the Bookings pipeline is visible.',
                'status' => 'requested',
                'agent_id' => $agentIds['renee-musselman'] ?? 0,
            ]);
        }
    }

    /**
     * Sample listings from before 1.6.0 (farm and land heavy). Moved to the trash, not
     * deleted, and only when the post still carries its seeded sample MLS number, so a
     * listing an owner reused for real inventory is left alone.
     */
    public static function retireOldSamples(): void
    {
        $retired = [
            'baltimore-pike-brick-farmhouse' => 'SC-1001',
            'marsh-creek-land-parcel' => 'SC-1002',
            'wheatland-farmhouse' => 'SC-1003',
            'seminary-ridge-cottage' => 'SC-1004',
            'rock-creek-grazing-land' => 'SC-1005',
            'oak-ridge-orchard-farm' => 'SC-1006',
            'herr-homestead' => 'SC-1007',
            'table-rock-view-lot' => 'SC-1008',
            'meadowview-ranch-home' => 'SC-1009',
            'mill-creek-country-store-parcel' => 'SC-1010',
            'spring-valley-colonial' => 'SC-1011',
        ];
        foreach ($retired as $slug => $mls) {
            $id = self::findId(Catalog::LISTING, $slug);
            if ($id > 0 && (string) Catalog::getMeta($id, 'mls_number', '') === $mls) {
                wp_trash_post($id);
            }
        }
    }

    public static function attachHeroImages(): void
    {
        $pages = [
            'home' => 'home',
            'listings' => 'listings',
            'areas' => 'areas',
            'guide' => 'guide',
            'agents' => 'agents',
            'contact' => 'contact',
            'book' => 'book',
            'blog' => 'blog',
        ];
        foreach ($pages as $slug => $key) {
            $id = self::findId('page', $slug);
            if ($id > 0) {
                self::ensureBundledHero($id, $key, true);
            }
        }

        $posts = [
            'book-a-home-showing' => 'post-showing',
            'first-time-buyer-checklist' => 'post-checklist',
            'land-vs-home-search' => 'post-land',
        ];
        foreach ($posts as $slug => $key) {
            $id = self::findId('post', $slug);
            if ($id > 0) {
                self::ensureBundledHero($id, $key, false);
            }
        }
    }

    private static function ensureBundledHero(int $postId, string $key, bool $setCopy): void
    {
        $thumbId = (int) get_post_thumbnail_id($postId);
        if ($thumbId > 0) {
            if ($setCopy && (string) Catalog::getMeta($postId, 'hero_image', '') === '') {
                Catalog::updateMeta($postId, 'hero_image', (string) $thumbId);
            }

            return;
        }

        $attachmentId = self::importBundledHero($key, $postId);
        if ($attachmentId <= 0) {
            if ($setCopy && (string) Catalog::getMeta($postId, 'hero_image', '') === '') {
                Catalog::updateMeta($postId, 'hero_image', HeroImage::url());
            }

            return;
        }
        set_post_thumbnail($postId, $attachmentId);
        if ($setCopy) {
            Catalog::updateMeta($postId, 'hero_image', (string) $attachmentId);
        }
    }

    private static function importBundledHero(string $key, int $parentId = 0): int
    {
        $title = 'Hero · '.$key;
        $existing = get_posts([
            'post_type' => 'attachment',
            'title' => $title,
            'posts_per_page' => 1,
            'post_status' => 'inherit',
            'fields' => 'ids',
        ]);
        if ($existing) {
            return (int) $existing[0];
        }

        $path = '';
        foreach (['public/images/heroes/'.$key.'.jpg', 'resources/images/heroes/'.$key.'.jpg'] as $relative) {
            $candidate = get_theme_file_path($relative);
            if (is_readable($candidate)) {
                $path = $candidate;
                break;
            }
        }
        if ($path === '') {
            return $key === 'home' ? self::sideloadRemote(HeroImage::DEFAULT, $title, $parentId, HeroImage::bundledAlt('home')) : 0;
        }

        if (! function_exists('media_handle_sideload')) {
            require_once ABSPATH.'wp-admin/includes/file.php';
            require_once ABSPATH.'wp-admin/includes/media.php';
            require_once ABSPATH.'wp-admin/includes/image.php';
        }

        $tmp = wp_tempnam($key.'.jpg');
        if (! $tmp || ! copy($path, $tmp)) {
            return 0;
        }

        $file = [
            'name' => $key.'.jpg',
            'tmp_name' => $tmp,
            'type' => 'image/jpeg',
            'error' => 0,
            'size' => (int) filesize($tmp),
        ];
        $id = media_handle_sideload($file, $parentId, $title);
        if (is_wp_error($id)) {
            wp_delete_file($tmp);

            return 0;
        }

        wp_update_post([
            'ID' => (int) $id,
            'post_title' => $title,
        ]);
        update_post_meta((int) $id, '_wp_attachment_image_alt', HeroImage::bundledAlt($key));

        return (int) $id;
    }

    /**
     * Sample photos in the seed files are Unsplash URLs. They are not shipped in the zip;
     * loading sample content copies each one into this site's media library once, so
     * visitors never request images from a third party.
     */
    public static function isRemoteSample(string $url): bool
    {
        return str_starts_with($url, 'https://images.unsplash.com/');
    }

    /**
     * Download a sample photo into the media library. Returns the attachment ID, or 0.
     * Reuses an earlier copy (matched by title) so re-seeding does not duplicate files.
     */
    public static function sideloadRemote(string $url, string $title, int $parentId = 0, string $alt = ''): int
    {
        if (! self::isRemoteSample($url)) {
            return 0;
        }

        $existing = get_posts([
            'post_type' => 'attachment',
            'title' => $title,
            'posts_per_page' => 1,
            'post_status' => 'inherit',
            'fields' => 'ids',
        ]);
        if ($existing) {
            return (int) $existing[0];
        }

        if (! function_exists('media_handle_sideload')) {
            require_once ABSPATH.'wp-admin/includes/file.php';
            require_once ABSPATH.'wp-admin/includes/media.php';
            require_once ABSPATH.'wp-admin/includes/image.php';
        }

        $base = (string) (preg_replace('/\?.*$/', '', $url) ?: $url);
        $tmp = download_url($base.'?auto=format&fit=crop&w=1600&q=75&fm=jpg', 20);
        if (is_wp_error($tmp)) {
            return 0;
        }

        $file = [
            'name' => sanitize_file_name(sanitize_title($title).'.jpg'),
            'tmp_name' => $tmp,
        ];
        $id = media_handle_sideload($file, $parentId, $title);
        if (is_wp_error($id)) {
            wp_delete_file($tmp);

            return 0;
        }

        wp_update_post(['ID' => (int) $id, 'post_title' => $title]);
        update_post_meta((int) $id, '_wp_attachment_image_alt', $alt !== '' ? $alt : $title);

        return (int) $id;
    }

    /**
     * One batch of the 1.6.0 clean-up: listing and agent photos, and page hero
     * fields, that still point at Unsplash become local attachments. Returns how many
     * remote URLs are left.
     */
    public static function localizeRemoteImages(int $limit = 3): int
    {
        $rows = get_posts([
            'post_type' => [Catalog::LISTING, Catalog::AGENT, 'page'],
            'post_status' => 'any',
            'posts_per_page' => $limit + 1,
            'fields' => 'ids',
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one-time admin batch, a few rows per run.
            'meta_query' => [
                'relation' => 'OR',
                ['key' => 'ks_image', 'value' => 'https://images.unsplash.com/', 'compare' => 'LIKE'],
                ['key' => 'ks_hero_image', 'value' => 'https://images.unsplash.com/', 'compare' => 'LIKE'],
            ],
        ]);

        foreach (array_slice($rows, 0, $limit) as $postId) {
            foreach (['image', 'hero_image'] as $key) {
                $url = (string) Catalog::getMeta((int) $postId, $key, '');
                if (! self::isRemoteSample($url)) {
                    continue;
                }
                $title = $key === 'hero_image' ? 'Hero · '.get_post_field('post_name', (int) $postId) : get_the_title((int) $postId).' · photo';
                $local = self::sideloadRemote($url, $title, (int) $postId);
                // A failed download clears the field so the page falls back to a local image.
                Catalog::updateMeta((int) $postId, $key, $local > 0 ? (string) $local : '');
            }
        }

        $pages = get_posts([
            'post_type' => 'page',
            'post_status' => 'any',
            'posts_per_page' => $limit,
            's' => 'images.unsplash.com',
            'search_columns' => ['post_content'],
        ]);
        foreach ($pages as $page) {
            $content = (string) preg_replace_callback(
                '#"imageUrl":"(https:(?:\\\\)?/(?:\\\\)?/images\.unsplash\.com/[^"]*)"#',
                function (array $m) use ($page): string {
                    $url = str_replace('\\/', '/', $m[1]);
                    $id = self::sideloadRemote($url, 'Hero · '.$page->post_name, $page->ID);
                    $local = $id > 0 ? (string) wp_get_attachment_image_url($id, 'full') : '';

                    return '"imageUrl":"'.esc_url_raw($local).'"';
                },
                $page->post_content
            );
            if ($content !== $page->post_content) {
                wp_update_post(wp_slash(['ID' => $page->ID, 'post_content' => $content]));
            }
        }

        // A full page batch may mean more pages are waiting; check again next time.
        return max(0, count($rows) - $limit) + (count($pages) >= $limit ? 1 : 0);
    }

    /** Trash WordPress's own "Hello world!" and "Sample Page", unless someone has edited them. */
    public static function cleanupDefaults(): void
    {
        foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $slug => $type) {
            $id = self::findId($type, $slug);
            if ($id <= 0 || get_post_field('post_modified_gmt', $id) !== get_post_field('post_date_gmt', $id)) {
                continue;
            }
            // An edit in the same second as the install leaves equal dates, but still saves a revision or an editor.
            if (get_post_meta($id, '_edit_last', true) || wp_get_post_revisions($id, ['fields' => 'ids'])) {
                continue;
            }
            wp_trash_post($id);
        }
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private static function upsertCpt(string $type, string $slug, string $title, array $meta, string $content = ''): int
    {
        $id = self::upsertPost($type, $slug, $title, $content);
        $featured = null;
        if (array_key_exists('featured', $meta)) {
            $featured = Catalog::isFeaturedFlag($meta['featured']);
            unset($meta['featured']);
        }
        if (isset($meta['image']) && is_string($meta['image']) && self::isRemoteSample($meta['image'])) {
            $existing = (string) Catalog::getMeta($id, 'image', '');
            $local = ctype_digit($existing) ? (int) $existing : self::sideloadRemote($meta['image'], $title.' · photo', $id);
            if ($local > 0) {
                $meta['image'] = (string) $local;
            } else {
                // Keep the card on its gradient rather than hotlinking the sample photo.
                unset($meta['image']);
            }
        }
        foreach ($meta as $key => $value) {
            Catalog::updateMeta($id, (string) $key, $value);
        }
        if ($featured !== null) {
            Catalog::setFeaturedFlag($id, $featured);
        }

        return $id;
    }

    private static function upsertPost(string $type, string $slug, string $title, string $content = '', string $excerpt = ''): int
    {
        $id = self::findId($type, $slug);
        $payload = [
            'post_type' => $type,
            'post_status' => 'publish',
            'post_title' => $title,
            'post_name' => $slug,
            'post_excerpt' => $excerpt,
        ];

        if ($id > 0) {
            // Preserve existing block content so re-seeding doesn't wipe Gutenberg markup.
            $existing = get_post($id);
            $existingContent = $existing instanceof \WP_Post ? $existing->post_content : '';
            $preserveBlocks = $content === '' && str_contains($existingContent, '<!-- wp:');
            $payload['post_content'] = $preserveBlocks ? $existingContent : $content;
            $payload['ID'] = $id;
            wp_update_post($payload);
        } else {
            $payload['post_content'] = $content;
            $id = (int) wp_insert_post($payload, true);
            if ($id <= 0) {
                return 0;
            }
        }

        return $id;
    }

    private static function findId(string $type, string $slug): int
    {
        $found = get_posts([
            'post_type' => $type,
            'name' => $slug,
            'post_status' => 'any',
            'numberposts' => 1,
            'fields' => 'ids',
        ]);

        return $found ? (int) $found[0] : 0;
    }

    private static function ensureCategory(string $name, string $slug): int
    {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && ! is_wp_error($term)) {
            return (int) $term->term_id;
        }
        $created = wp_insert_term($name, 'category', ['slug' => $slug]);
        if (is_wp_error($created)) {
            return 0;
        }

        return (int) $created['term_id'];
    }

    private static function extractPostBody(string $file): string
    {
        if (! is_readable($file)) {
            return '';
        }
        $html = (string) file_get_contents($file); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file, not a URL.
        if (preg_match('#<div class="post-body">(.*?)</div>#s', $html, $match)) {
            return trim($match[1]);
        }

        return $html;
    }

    private static function seedPageCopy(int $id): void
    {
        if ($id <= 0) {
            return;
        }

        foreach (PageCopy::schemaForPost($id) as $key => $def) {
            update_post_meta($id, Catalog::metaKey($key), $def['default'] ?? '');
        }
    }

    /**
     * Populate post_content with Gutenberg block markup for all seeded pages.
     * Runs after attachHeroImages() so the hero image URL resolves correctly.
     */
    public static function buildPageBlocks(): void
    {
        BlockMigration::forceRebuildAll();

        foreach (['home', 'listings', 'areas', 'guide', 'agents', 'contact', 'book', 'blog'] as $slug) {
            $id = self::findId('page', $slug);
            if ($id > 0) {
                BlockMigration::markMigrated($id);
            }
        }
    }
}
