@extends('layouts.app')

@section('title', 'Home - Peanech Real Estate')

@section('content')
    <!-- Hero Search Section -->
    @include('sections.hero')
    <!-- Featured Properties -->
    @include('sections.featured-properties')
    <!-- Hot New Developments -->
    @include('sections.hot-new-developments')
    <!-- Latest Properties -->
    @include('sections.latest-properties')
    <!-- Location-Based Filters -->
    @include('sections.location-filters')
    <!-- Call-to-Action for Property Owners -->
    @include('sections.cta-property-owners')
    <!-- Real Estate News & Guides -->
    @include('sections.real-estate-news')
    <!-- Partner & Agency Logos -->
    @include('sections.partner-logos')
@endsection
