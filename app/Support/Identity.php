<?php

namespace App\Support;

/**
 * Buyer-facing office identity. Customizer first, concept defaults second.
 */
class Identity
{
    public static function brandName(): string
    {
        $mod = trim((string) get_theme_mod('ks_brand_name', ''));
        if ($mod !== '' && ! self::isRetiredBrand($mod)) {
            return $mod;
        }

        $name = (string) get_bloginfo('name', 'display');
        if ($name !== '' && ! self::isRetiredBrand($name)) {
            return $name;
        }

        return 'Acreline';
    }

    public static function tagline(): string
    {
        $mod = trim((string) get_theme_mod('ks_tagline', ''));
        if ($mod !== '') {
            return $mod;
        }

        $desc = (string) get_bloginfo('description', 'display');

        return $desc !== '' ? $desc : __('Homes · neighborhoods · local agents', 'acreline');
    }

    public static function phone(): string
    {
        $phone = trim((string) get_theme_mod('ks_phone', '(555) 010-0455'));

        return $phone !== '' ? $phone : '(555) 010-0455';
    }

    public static function phoneHref(): string
    {
        return Catalog::telHref(self::phone());
    }

    public static function email(): string
    {
        $email = sanitize_email((string) get_theme_mod('ks_email', 'hello@acreline-concept.test'));
        if ($email === '' || self::isRetiredBrand($email)) {
            return 'hello@acreline-concept.test';
        }

        return $email;
    }

    public static function address(): string
    {
        $address = trim((string) get_theme_mod('ks_address', "100 Concept Way\nSample Borough, PA 00000"));

        return $address !== '' ? $address : "100 Concept Way\nSample Borough, PA 00000";
    }

    public static function hours(): string
    {
        $hours = trim((string) get_theme_mod('ks_hours', "Mon–Fri 9:00–5:00\nSat by appointment\nSun closed (demo)"));

        return $hours !== '' ? $hours : "Mon–Fri 9:00–5:00\nSat by appointment\nSun closed (demo)";
    }

    public static function footerBlurb(): string
    {
        $blurb = trim((string) get_theme_mod('ks_footer_blurb', ''));
        if ($blurb !== '') {
            return $blurb;
        }

        if (! self::showDemoChrome()) {
            return '';
        }

        return __('Acreline sample office by Matt Hummel. Fiction only — not a licensed brokerage or live MLS feed.', 'acreline');
    }

    public static function ctaLabel(): string
    {
        $label = trim((string) get_theme_mod('ks_cta_label', ''));

        return $label !== '' ? $label : __('Book a showing', 'acreline');
    }

    public static function bookUrl(): string
    {
        $custom = trim((string) get_theme_mod('ks_cta_url', ''));
        if ($custom !== '') {
            return $custom;
        }

        $page = get_page_by_path('book');

        return $page instanceof \WP_Post ? (string) get_permalink($page) : home_url('/book/');
    }

    public static function showDemoChrome(): bool
    {
        return \App\ks_hero_value_on(get_theme_mod('ks_show_demo_chrome', acreline_is_concept_demo()));
    }

    public static function showCredit(): bool
    {
        return (bool) get_theme_mod('ks_show_credit', acreline_is_concept_demo());
    }

    /**
     * Floating front-end color style switcher. On by default only on the concept demo.
     */
    public static function showStyleSwitcher(): bool
    {
        if (is_customize_preview()) {
            return \App\ks_hero_value_on(get_theme_mod('ks_show_style_switcher', acreline_is_concept_demo()));
        }

        return (string) \App\ks_setting('ks_show_style_switcher') !== '0';
    }

    public static function creditText(): string
    {
        $text = trim((string) get_theme_mod('ks_credit_text', ''));

        return $text !== '' ? $text : __('Theme by Matt Hummel', 'acreline');
    }

    public static function creditUrl(): string
    {
        return trim((string) get_theme_mod('ks_credit_url', 'https://matthummel.com'));
    }

    public static function accent(): string
    {
        $scheme = ColorSchemes::current();
        $hex = sanitize_hex_color((string) get_theme_mod('ks_accent', $scheme['accent']));

        return $hex ?: $scheme['accent'];
    }

    public static function paper(): string
    {
        $scheme = ColorSchemes::current();
        $hex = sanitize_hex_color((string) get_theme_mod('ks_paper', $scheme['paper']));

        return $hex ?: $scheme['paper'];
    }

    public static function ink(): string
    {
        $scheme = ColorSchemes::current();
        $hex = sanitize_hex_color((string) get_theme_mod('ks_ink', $scheme['ink']));

        return $hex ?: $scheme['ink'];
    }

    public static function headerSticky(): bool
    {
        return (bool) get_theme_mod('ks_header_sticky', true);
    }

    public static function heroKenBurns(): bool
    {
        if (is_customize_preview()) {
            return \App\ks_hero_value_on(get_theme_mod('ks_hero_ken_burns', true));
        }

        return (string) \App\ks_setting('ks_hero_ken_burns') !== '0';
    }

    public static function heroSearchTilt(): bool
    {
        if (is_customize_preview()) {
            return \App\ks_hero_value_on(get_theme_mod('ks_hero_search_tilt', true));
        }

        return (string) \App\ks_setting('ks_hero_search_tilt') !== '0';
    }

    public static function headerStyle(): string
    {
        $style = sanitize_key((string) get_theme_mod('ks_header_style', 'standard'));

        return in_array($style, ['standard', 'compact'], true) ? $style : 'standard';
    }

    /**
     * @return list<string>
     */
    public static function headerClasses(): array
    {
        $classes = [];
        $classes[] = self::headerSticky() ? 'is-sticky' : 'is-static';
        if (self::headerStyle() === 'compact') {
            $classes[] = 'is-compact';
        }

        return $classes;
    }

    /**
     * @return array<string, string>
     */
    public static function social(): array
    {
        $out = [];
        foreach (['facebook', 'instagram', 'youtube', 'linkedin', 'x'] as $key) {
            $url = esc_url_raw((string) get_theme_mod('ks_social_'.$key, ''));
            if ($url !== '') {
                $out[$key] = $url;
            }
        }

        return $out;
    }

    /**
     * Top bar configuration. Returns false when the bar is disabled.
     *
     * @return array<string, mixed>|false
     */
    public static function topBar(): array|false
    {
        if (! get_theme_mod('ks_top_bar_enable', false)) {
            return false;
        }

        $style = self::topBarStyle();

        $badge = sanitize_text_field((string) get_theme_mod('ks_top_bar_badge', ''));
        $message = sanitize_text_field((string) get_theme_mod('ks_top_bar_message', ''));
        $messageUrl = esc_url_raw((string) get_theme_mod('ks_top_bar_message_url', ''));
        $ctaLabel = sanitize_text_field((string) get_theme_mod('ks_top_bar_cta_label', ''));
        $ctaUrl = esc_url_raw((string) get_theme_mod('ks_top_bar_cta_url', ''));

        // Contact items — use values from Identity when toggled on.
        $showPhone = (bool) get_theme_mod('ks_top_bar_show_phone', true);
        $showEmail = (bool) get_theme_mod('ks_top_bar_show_email', false);
        $showAddress = (bool) get_theme_mod('ks_top_bar_show_address', false);
        $showHours = (bool) get_theme_mod('ks_top_bar_show_hours', false);

        // Social icons — only listed when the platform's URL is also set.
        $allSocial = self::social();
        $socialIcons = [];
        foreach (['facebook', 'instagram', 'youtube', 'linkedin', 'x'] as $key) {
            if (get_theme_mod('ks_top_bar_show_'.$key, false) && isset($allSocial[$key])) {
                $socialIcons[$key] = $allSocial[$key];
            }
        }

        $tokens = self::topBarTokens($style);

        return [
            'style' => $style,
            'bgColor' => $tokens['bg'],
            'textColor' => $tokens['text'],
            'cssVars' => $tokens['css'],
            'badge' => $badge,
            'message' => $message,
            'messageUrl' => $messageUrl,
            'ctaLabel' => $ctaLabel,
            'ctaUrl' => $ctaUrl,
            'showPhone' => $showPhone,
            'showEmail' => $showEmail,
            'showAddress' => $showAddress,
            'showHours' => $showHours,
            'socialIcons' => $socialIcons,
            'dismissible' => (bool) get_theme_mod('ks_top_bar_dismissible', false),
            'phone' => self::phone(),
            'phoneHref' => self::phoneHref(),
            'email' => self::email(),
            'address' => self::address(),
            'hours' => self::hours(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function toArray(): array
    {
        return [
            'brand' => self::brandName(),
            'tagline' => self::tagline(),
            'phone' => self::phone(),
            'phoneHref' => self::phoneHref(),
            'email' => self::email(),
            'address' => self::address(),
            'hours' => self::hours(),
            'footerBlurb' => self::footerBlurb(),
            'ctaLabel' => self::ctaLabel(),
            'bookUrl' => self::bookUrl(),
            'showDemoChrome' => self::showDemoChrome(),
            'showStyleSwitcher' => self::showStyleSwitcher(),
            'showCredit' => self::showCredit(),
            'creditText' => self::creditText(),
            'creditUrl' => self::creditUrl(),
            'social' => self::social(),
            'hasLogo' => has_custom_logo(),
            'headerSticky' => self::headerSticky(),
            'heroKenBurns' => self::heroKenBurns(),
            'heroSearchTilt' => self::heroSearchTilt(),
            'headerStyle' => self::headerStyle(),
            'headerClass' => implode(' ', self::headerClasses()),
            'colorScheme' => ColorSchemes::currentKey(),
            'topBar' => self::topBar(),
        ];
    }

    public static function isRetiredBrand(string $value): bool
    {
        $hay = strtolower($value);

        return str_contains($hay, 'keystone')
            || str_contains($hay, 'keystone-concept.test');
    }

    public static function cssVariables(): string
    {
        return self::cssFromPalette(self::accent(), self::paper(), self::ink());
    }

    public static function cssFromPalette(string $accent, string $paper, string $ink): string
    {
        $accent = sanitize_hex_color($accent) ?: '#1f6b4a';
        $paper = sanitize_hex_color($paper) ?: '#f5f4f1';
        $ink = sanitize_hex_color($ink) ?: '#141210';

        $a = self::hexToRgb($accent);
        $p = self::hexToRgb($paper);
        $i = self::hexToRgb($ink);

        $dark = self::shadeHex($accent, 0.82);
        $soft = sprintf('rgba(%d,%d,%d,.16)', $a[0], $a[1], $a[2]);
        $glow = sprintf('rgba(%d,%d,%d,.28)', $a[0], $a[1], $a[2]);
        $wash = sprintf('rgba(%d,%d,%d,.08)', $a[0], $a[1], $a[2]);
        $paper2 = self::mixHex($paper, $ink, 0.06);
        $paper3 = self::mixHex($paper, $ink, 0.12);
        $line = self::mixHex($paper, $ink, 0.22);
        $inkSoft = self::textOnSurfaces(self::mixHex($ink, $paper, 0.28), [$paper, '#ffffff'], 4.5, $ink);
        $inkFaint = self::textOnSurfaces(self::mixHex($ink, $paper, 0.42), [$paper, '#ffffff'], 4.5, $ink);
        $headerR = min(255, $p[0] + 8);
        $headerG = min(255, $p[1] + 8);
        $headerB = min(255, $p[2] + 6);
        $headerSolid = sprintf('#%02x%02x%02x', $headerR, $headerG, $headerB);
        $headerBg = sprintf('rgba(%d,%d,%d,.88)', $headerR, $headerG, $headerB);
        // Solid once the page scrolls, so content never shows through the sticky header.
        $headerBgScrolled = $headerSolid;
        $inkWash = sprintf('rgba(%d,%d,%d,.04)', $i[0], $i[1], $i[2]);

        $palette = ['accent' => $accent, 'paper' => $paper, 'ink' => $ink];
        $navHoverBg = $paper2;
        $navCurrentBg = self::mixHex($headerSolid, $accent, 0.18);
        $navText = self::readableOn($headerSolid, $accent, $palette);
        $navHover = self::readableOn($navHoverBg, $ink, $palette);
        $navCurrent = self::readableOn($navCurrentBg, $dark, $palette);
        $navIcon = self::readableIconOn($headerSolid, $palette);
        $accentText = self::textOnSurfaces($accent, [$paper, '#ffffff'], 4.5, $ink);
        $onAccent = self::readableOn($accent, $paper, $palette);
        $onAccentHover = self::readableOn($dark, $onAccent, $palette);
        $tb = self::topBarTokens(self::topBarStyle(), $accent, $paper, $ink);
        $cta = self::ctaBandCss($accent, $paper, $ink, $dark);
        $footer = self::footerCss($accent, $paper, $ink, $palette);

        return ':root{--accent:'.$accent.';--accent-dark:'.$dark.';--accent-soft:'.$soft.';--accent-glow:'.$glow.';--accent-wash:'.$wash.';--accent-text:'.$accentText.';--on-accent:'.$onAccent.';--on-accent-hover:'.$onAccentHover.';--success:'.$accent.';--paper:'.$paper.';--paper-2:'.$paper2.';--paper-3:'.$paper3.';--line:'.$line.';--ink:'.$ink.';--ink-soft:'.$inkSoft.';--ink-faint:'.$inkFaint.';--field-text:'.$ink.';--header-bg:'.$headerBg.';--header-bg-scrolled:'.$headerBgScrolled.';--ink-wash:'.$inkWash.';--nav-text:'.$navText.';--nav-hover:'.$navHover.';--nav-hover-bg:'.$navHoverBg.';--nav-current:'.$navCurrent.';--nav-current-bg:'.$navCurrentBg.';--nav-icon:'.$navIcon.';--nav-surface:'.$headerSolid.';--nav-drawer-bg:'.$paper.';'.$tb['css'].';'.$cta.';'.$footer.';}';
    }

    /**
     * Dark / Accent / Light / Custom — same keys as Customize → Top Bar.
     */
    public static function topBarStyle(): string
    {
        $style = sanitize_key((string) get_theme_mod('ks_top_bar_style', 'accent'));

        return in_array($style, ['dark', 'accent', 'light', 'custom'], true) ? $style : 'accent';
    }

    /**
     * Theme-color tokens for the top bar (desktop + mobile) with WCAG AA text.
     * Uses the given palette (or ks_accent / ks_paper / ks_ink). Custom override stays.
     *
     * @return array{bg:string,text:string,css:string}
     */
    public static function topBarTokens(string $style, ?string $accent = null, ?string $paper = null, ?string $ink = null): array
    {
        if (! in_array($style, ['dark', 'accent', 'light', 'custom'], true)) {
            $style = 'accent';
        }

        $accent = sanitize_hex_color((string) $accent) ?: self::accent();
        $paper = sanitize_hex_color((string) $paper) ?: self::paper();
        $ink = sanitize_hex_color((string) $ink) ?: self::ink();
        $palette = ['accent' => $accent, 'paper' => $paper, 'ink' => $ink];
        $paper2 = self::mixHex($paper, $ink, 0.06);
        $inkSoft = self::mixHex($ink, $paper, 0.28);

        $customBg = sanitize_hex_color((string) get_theme_mod('ks_top_bar_bg', '#141210')) ?: $ink;
        $customText = sanitize_hex_color((string) get_theme_mod('ks_top_bar_text_color', '#fffcf7')) ?: $paper;

        if ($style === 'custom') {
            $bg = $customBg;
            $preferred = $customText;
        } elseif ($style === 'accent') {
            $bg = $accent;
            $preferred = $paper;
        } elseif ($style === 'light') {
            $bg = $paper2;
            $preferred = $inkSoft;
        } else {
            $bg = $ink;
            $preferred = $paper;
        }

        $textStrong = self::readableOn($bg, $preferred, $palette);
        $text = self::mixHex($textStrong, $bg, 0.12);
        if (self::contrastRatio($bg, $text) < 4.5) {
            $text = $textStrong;
        }
        $icon = self::readableIconOn($bg, $palette);
        $line = self::mixToContrast(self::mixHex($textStrong, $bg, 0.78), $bg, 3.0, $textStrong);
        $badgeBg = self::surfaceForText($textStrong, $bg, 0.16, 4.5);
        $ctaBg = self::surfaceForText($textStrong, $bg, 0.14, 4.5);
        $ctaHover = self::surfaceForText($textStrong, $bg, 0.26, 4.5);
        $ctaBorder = self::mixToContrast($line, $bg, 3.0, $textStrong);

        $css = '--tb-bg:'.$bg
            .';--tb-text:'.$text
            .';--tb-text-strong:'.$textStrong
            .';--tb-icon:'.$icon
            .';--tb-line:'.$line
            .';--tb-badge-bg:'.$badgeBg
            .';--tb-cta-bg:'.$ctaBg
            .';--tb-cta-hover:'.$ctaHover
            .';--tb-cta-border:'.$ctaBorder;

        return [
            'bg' => $bg,
            'text' => $textStrong,
            'css' => $css,
        ];
    }

    /**
     * Marketing CTA band tokens (default gradient, accent fill, ink fill).
     * Text and buttons use readableOn() so pale / custom accents stay AA.
     */
    public static function ctaBandCss(string $accent, string $paper, string $ink, string $dark): string
    {
        $accent = sanitize_hex_color($accent) ?: '#1f6b4a';
        $paper = sanitize_hex_color($paper) ?: '#f5f4f1';
        $ink = sanitize_hex_color($ink) ?: '#141210';
        $dark = sanitize_hex_color($dark) ?: self::shadeHex($accent, 0.82);
        $palette = ['accent' => $accent, 'paper' => $paper, 'ink' => $ink];
        $a = self::hexToRgb($accent);
        $glow = sprintf('rgba(%d,%d,%d,.45)', $a[0], $a[1], $a[2]);
        $glowSoft = sprintf('rgba(%d,%d,%d,.28)', $a[0], $a[1], $a[2]);

        $default = self::ctaSurfaceVars('', $ink, self::mixHex($ink, $accent, 0.48), $glow, $accent, $paper, $ink, $dark, $palette);
        $accentSurf = self::ctaSurfaceVars('accent', $accent, $accent, $glowSoft, $accent, $paper, $ink, $dark, $palette);
        $darkSurf = self::ctaSurfaceVars('dark', $ink, $ink, $glowSoft, $accent, $paper, $ink, $dark, $palette);

        return $default['css'].';'.$accentSurf['css'].';'.$darkSurf['css'];
    }

    /**
     * Footer / Equal Housing tokens — readable on --ink for every scheme.
     *
     * @param  array{accent: string, paper: string, ink: string}  $palette
     */
    private static function footerCss(string $accent, string $paper, string $ink, array $palette): string
    {
        $strong = self::readableOn($ink, $paper, $palette);
        $text = self::mixToContrast(self::mixHex($strong, $ink, 0.16), $ink, 4.5, $strong);
        $muted = self::mixToContrast(self::mixHex($strong, $ink, 0.26), $ink, 4.5, $strong);
        $accentOnInk = self::mixToContrast(self::mixHex($accent, $paper, 0.42), $ink, 4.5, $paper);
        $icon = self::readableIconOn($ink, $palette);
        $line = self::mixHex($strong, $ink, 0.82);

        return '--footer-text:'.$text
            .';--footer-muted:'.$muted
            .';--footer-strong:'.$strong
            .';--footer-accent:'.$accentOnInk
            .';--footer-icon:'.$icon
            .';--footer-line:'.$line;
    }

    /**
     * Contrast-safe colors for one CTA surface. Empty $prefix → --cta-*; else --cta-{prefix}-*.
     *
     * @param  array{accent: string, paper: string, ink: string}  $palette
     * @return array{from: string, to: string, text: string, css: string}
     */
    private static function ctaSurfaceVars(
        string $prefix,
        string $from,
        string $to,
        string $glow,
        string $accent,
        string $paper,
        string $ink,
        string $dark,
        array $palette,
    ): array {
        $text = self::readableOn($from, $paper, $palette);
        if (self::contrastRatio($to, $text) < 4.5) {
            $text = self::readableOn($to, $text, $palette);
        }

        $muted = self::mixHex($text, $from, 0.28);
        if (self::contrastRatio($from, $muted) < 4.5 || self::contrastRatio($to, $muted) < 4.5) {
            $muted = $text;
        }

        // The lighter stop is mixed with accent, so it always looks close.
        // Only invert the fill when accent disappears into the darker stop (e.g. Charcoal).
        $btnBg = $accent;
        if (self::contrastRatio($from, $accent) < 1.6) {
            $btnBg = $paper;
        }
        $btnPreferred = ($btnBg === $paper) ? $ink : $paper;
        $btnText = self::readableOn($btnBg, $btnPreferred, $palette);
        $btnHover = ($btnBg === $accent) ? $dark : self::mixHex($btnBg, $ink, 0.14);
        $btnHoverText = self::readableOn($btnHover, $btnText, $palette);

        $outline = $text;
        $outlineBorder = self::mixToContrast(self::mixHex($text, $from, 0.35), $from, 3.0, $text);
        $outlineHoverBg = $text;
        $outlineHoverText = self::readableOn($outlineHoverBg, $ink, $palette);

        $p = $prefix === '' ? '--cta-' : '--cta-'.$prefix.'-';
        $css = $p.'from:'.$from
            .';'.$p.'to:'.$to
            .';'.$p.'glow:'.$glow
            .';'.$p.'text:'.$text
            .';'.$p.'muted:'.$muted
            .';'.$p.'btn-bg:'.$btnBg
            .';'.$p.'btn-text:'.$btnText
            .';'.$p.'btn-hover:'.$btnHover
            .';'.$p.'btn-hover-text:'.$btnHoverText
            .';'.$p.'outline:'.$outline
            .';'.$p.'outline-border:'.$outlineBorder
            .';'.$p.'outline-hover-bg:'.$outlineHoverBg
            .';'.$p.'outline-hover-text:'.$outlineHoverText;

        return [
            'from' => $from,
            'to' => $to,
            'text' => $text,
            'css' => $css,
        ];
    }

    /**
     * First theme color (preferred, then paper / ink / accent) that meets 4.5:1 on $bg.
     *
     * @param  array{accent?: string, paper?: string, ink?: string}|null  $palette
     */
    public static function readableOn(string $bg, ?string $preferred = null, ?array $palette = null): string
    {
        $accent = sanitize_hex_color((string) ($palette['accent'] ?? '')) ?: self::accent();
        $paper = sanitize_hex_color((string) ($palette['paper'] ?? '')) ?: self::paper();
        $ink = sanitize_hex_color((string) ($palette['ink'] ?? '')) ?: self::ink();

        $candidates = [];
        foreach ([$preferred, $paper, $ink, $accent, '#ffffff', '#141210'] as $hex) {
            if (! is_string($hex) || $hex === '') {
                continue;
            }
            $clean = sanitize_hex_color($hex);
            if ($clean && ! in_array($clean, $candidates, true)) {
                $candidates[] = $clean;
            }
        }

        $best = $candidates[0] ?? '#ffffff';
        $bestRatio = 0.0;
        foreach ($candidates as $fg) {
            $ratio = self::contrastRatio($bg, $fg);
            if ($ratio >= 4.5) {
                return $fg;
            }
            if ($ratio > $bestRatio) {
                $bestRatio = $ratio;
                $best = $fg;
            }
        }

        return $best;
    }

    /**
     * Accent on the bar when it contrasts; otherwise the readable text color.
     * Covers accent-on-paper (light bar) and paper-on-accent (accent bar).
     *
     * @param  array{accent?: string, paper?: string, ink?: string}|null  $palette
     */
    public static function readableIconOn(string $bg, ?array $palette = null): string
    {
        $accent = sanitize_hex_color((string) ($palette['accent'] ?? '')) ?: self::accent();
        if (self::contrastRatio($bg, $accent) >= 3.0) {
            return $accent;
        }

        return self::readableOn($bg, null, $palette);
    }

    /**
     * Mix $fg toward $toward until contrast vs $bg is at least $min.
     */
    private static function mixToContrast(string $fg, string $bg, float $min, string $toward): string
    {
        if (self::contrastRatio($fg, $bg) >= $min) {
            return $fg;
        }

        $best = $toward;
        $bestRatio = self::contrastRatio($toward, $bg);
        for ($i = 1; $i <= 24; $i++) {
            $try = self::mixHex($fg, $toward, $i / 24);
            $ratio = self::contrastRatio($try, $bg);
            if ($ratio >= $min) {
                return $try;
            }
            if ($ratio > $bestRatio) {
                $bestRatio = $ratio;
                $best = $try;
            }
        }

        return $best;
    }

    /**
     * Keep $fg readable on every background in $bgs by mixing toward $toward.
     *
     * @param  list<string>  $bgs
     */
    private static function textOnSurfaces(string $fg, array $bgs, float $min, string $toward): string
    {
        foreach ($bgs as $bg) {
            $clean = sanitize_hex_color($bg);
            if ($clean) {
                $fg = self::mixToContrast($fg, $clean, $min, $toward);
            }
        }

        return $fg;
    }

    /**
     * Tint $bg toward $text, then darken/lighten back toward $bg until $text stays AA.
     */
    private static function surfaceForText(string $text, string $bg, float $tintTowardText, float $min): string
    {
        $amountTowardBg = max(0.0, min(1.0, 1 - $tintTowardText));
        for ($step = 0; $step <= 24; $step++) {
            $amount = min(1.0, $amountTowardBg + $step * 0.02);
            $surface = self::mixHex($text, $bg, $amount);
            if (self::contrastRatio($text, $surface) >= $min) {
                return $surface;
            }
        }

        return $bg;
    }

    private static function hexLuminance(string $hex): float
    {
        [$r, $g, $b] = self::hexToRgb($hex);
        $channel = static function (int $c): float {
            $n = $c / 255;

            return $n <= 0.03928 ? $n / 12.92 : (($n + 0.055) / 1.055) ** 2.4;
        };

        return 0.2126 * $channel($r) + 0.7152 * $channel($g) + 0.0722 * $channel($b);
    }

    private static function contrastRatio(string $a, string $b): float
    {
        $l1 = self::hexLuminance($a);
        $l2 = self::hexLuminance($b);
        $hi = max($l1, $l2);
        $lo = min($l1, $l2);

        return ($hi + 0.05) / ($lo + 0.05);
    }

    /**
     * @return array{0:int,1:int,2:int}
     */
    private static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $int = hexdec($hex);

        return [($int >> 16) & 255, ($int >> 8) & 255, $int & 255];
    }

    private static function shadeHex(string $hex, float $factor): string
    {
        [$r, $g, $b] = self::hexToRgb($hex);
        $r = max(0, min(255, (int) round($r * $factor)));
        $g = max(0, min(255, (int) round($g * $factor)));
        $b = max(0, min(255, (int) round($b * $factor)));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }

    private static function mixHex(string $from, string $toward, float $amount): string
    {
        [$r1, $g1, $b1] = self::hexToRgb($from);
        [$r2, $g2, $b2] = self::hexToRgb($toward);
        $r = max(0, min(255, (int) round($r1 + ($r2 - $r1) * $amount)));
        $g = max(0, min(255, (int) round($g1 + ($g2 - $g1) * $amount)));
        $b = max(0, min(255, (int) round($b1 + ($b2 - $b1) * $amount)));

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
