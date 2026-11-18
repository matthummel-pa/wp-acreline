@extends('layouts.app')

@section('content')
  @include('partials.breadcrumbs')

  @include('partials.page-hero', [
    'heroBrand' => $identity['brand'] ?? 'Acreline',
    'heroEyebrow' => '404',
    'heroTitle' => __('That page isn’t here.', 'acreline'),
    'heroText' => __('The link may be old, or this demo page hasn’t been created yet. Use the paths below — they match the concept site.', 'acreline'),
    'headingId' => 'error-hero-heading',
    'heroActions' => [
      ['href' => home_url('/'), 'label' => __('Back home', 'acreline'), 'class' => 'btn btn-primary'],
      ['href' => home_url('/listings'), 'label' => __('Browse listings', 'acreline'), 'class' => 'btn btn-outline light'],
    ],
  ])

  <section class="section">
    <div class="wrap">
      <div class="intent-grid dest-grid">
        <a class="intent-card" href="{{ home_url('/') }}">
          <strong>{{ __('Home', 'acreline') }}</strong>
          <span>{{ __('Search samples, price a demo home, or book a showing.', 'acreline') }}</span>
          <em>{{ __('Go to homepage', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/listings') }}">
          <strong>{{ __('Listings', 'acreline') }}</strong>
          <span>{{ __('Eight fictional homes and neighborhoods.', 'acreline') }}</span>
          <em>{{ __('Browse inventory', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/book/') }}">
          <strong>{{ __('Book', 'acreline') }}</strong>
          <span>{{ __('Pick a sample address, date, and time slot.', 'acreline') }}</span>
          <em>{{ __('Request a showing', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/guide') }}">
          <strong>{{ __('Buyer guide', 'acreline') }}</strong>
          <span>{{ __('Payment, inspection, and neighborhood notes.', 'acreline') }}</span>
          <em>{{ __('Open buyer tools', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/areas') }}">
          <strong>{{ __('Areas', 'acreline') }}</strong>
          <span>{{ __('Sample neighborhoods you can rename for your market.', 'acreline') }}</span>
          <em>{{ __('Scan areas', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/contact') }}">
          <strong>{{ __('Contact', 'acreline') }}</strong>
          <span>{{ __('100 Concept Way · (555) 010-0455 · sample form.', 'acreline') }}</span>
          <em>{{ __('Reach the office', 'acreline') }} →</em>
        </a>
      </div>
    </div>
  </section>
@endsection
