{{--
  Template Name: Simple page
--}}

@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    @include('partials.breadcrumbs')
    {{-- The hero blocks print the h1. A page without one shows its own title. --}}
    @php($body = view('partials.page-body')->render())
    @unless(str_contains($body, '<h1'))
      @include('partials.page-header')
    @endunless
    {!! $body !!}
  @endwhile
@endsection
