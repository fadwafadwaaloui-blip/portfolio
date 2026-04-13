@extends('front.layout.layout')

@section('title', 'Home')

@section('content')

    @include('front.section.hero')
    @include('front.section.about')
    @include('front.section.stats')
    @include('front.section.skills')
    @include('front.section.resume')
    @include('front.section.services')
    @include('front.section.portfolio')
    @include('front.section.testimonials')
    @include('front.section.contact')

@endsection