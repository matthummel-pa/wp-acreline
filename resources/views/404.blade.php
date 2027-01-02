@extends('layouts.app')

@section('content')
  @include('partials.breadcrumbs')

  @include('partials.page-hero', [
    'heroBrand' => $identity['brand'] ?? 'Acreline',
    'heroEyebrow' => '404',
    'heroTitle' => __('That page isn’t here.', 'acreline'),
    'heroText' => __('The link may be old, or the page may have moved. Try one of these instead.', 'acreline'),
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
          <span>{{ __('Search homes, run the numbers, or book a showing.', 'acreline') }}</span>
          <em>{{ __('Go to homepage', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/listings') }}">
          <strong>{{ __('Listings', 'acreline') }}</strong>
          <span>{{ __('Homes for sale, with filters for price and area.', 'acreline') }}</span>
          <em>{{ __('Browse inventory', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/book/') }}">
          <strong>{{ __('Book', 'acreline') }}</strong>
          <span>{{ __('Pick a home, a date and a time.', 'acreline') }}</span>
          <em>{{ __('Request a showing', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/guide') }}">
          <strong>{{ __('Buyer guide', 'acreline') }}</strong>
          <span>{{ __('Payment, inspection, and neighborhood notes.', 'acreline') }}</span>
          <em>{{ __('Open buyer tools', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/areas') }}">
          <strong>{{ __('Areas', 'acreline') }}</strong>
          <span>{{ __('The neighborhoods we cover.', 'acreline') }}</span>
          <em>{{ __('Scan areas', 'acreline') }} →</em>
        </a>
        <a class="intent-card" href="{{ home_url('/contact') }}">
          <strong>{{ __('Contact', 'acreline') }}</strong>
          <span>{{ __('Call, email, or send us a message.', 'acreline') }}</span>
          <em>{{ __('Reach the office', 'acreline') }} →</em>
        </a>
      </div>
    </div>
  </section>
@endsection
