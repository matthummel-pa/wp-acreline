<!doctype html>
<html @php(language_attributes())>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="{{ \App\Support\Identity::accent() }}">
    <meta name="author" content="{{ $identity['brand'] ?? get_bloginfo('name') }}">
    @php(do_action('get_header'))
    @php(wp_head())

    {{--
      Print before @vite and skip LiteSpeed delay. Hostinger/LiteSpeed was rewriting
      this as type="litespeed/javascript", so the Vite module booted without ACRELINE
      and the first tap (hamburger / listing cards) only loaded the delayed blob.
    --}}
    <!-- litespeed nooptimize start -->
    <script data-no-optimize="1" data-no-defer="1">
      window.ACRELINE = @json($keystone);
      window.KEYSTONE = window.ACRELINE;
      document.dispatchEvent(new Event('acreline:ready'));
    </script>
    <!-- litespeed nooptimize end -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- After Vite: compiled :root fallbacks (--tb-*, --cta-*, --nav-*) must not beat Identity tokens. --}}
    <style id="keystone-identity">{!! \App\Support\Identity::cssVariables() !!}</style>
    <!-- litespeed nooptimize start -->
    <style data-no-optimize="1">
      /* Beat compiled CSS and html.js-ready — JS must not blank homepage bands. */
      .reveal,html.js-ready .reveal,html.js-ready .reveal:not(.in-view){opacity:1!important;transform:none}
    </style>
    <!-- litespeed nooptimize end -->
  </head>

  <body @php(body_class())>
    @php(wp_body_open())

    @if (! empty($identity['showDemoChrome']))
      <p class="demo-banner" role="note">
        <strong>{{ __('Acreline demo', 'acreline') }}</strong>
        {{ __('Fiction only. Sample listings, 555 phones, and @acreline-concept.test emails. Not a live MLS, brokerage, or booking system.', 'acreline') }}
      </p>
    @endif

    @include('sections.header')

    <main id="main" class="main" tabindex="-1">
      @yield('content')
    </main>

    @hasSection('sidebar')
      <aside class="sidebar">
        @yield('sidebar')
      </aside>
    @endif

    @include('sections.footer')
    @include('partials.chat')

    @if (! empty($identity['showStyleSwitcher']))
      @include('partials.style-switcher')
    @endif

    @if (! empty($identity['showDemoChrome']) && ! empty($identity['creditUrl']))
      <a href="{{ esc_url($identity['creditUrl']) }}" class="concept-badge" rel="nofollow noopener">{{ $identity['creditText'] }}</a>
    @endif

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
