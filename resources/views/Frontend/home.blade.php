@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')

@include('frontend.sections.banner')
@include('frontend.sections.activities')
@include('frontend.sections.courses')
@include('frontend.sections.about')
@include('frontend.sections.teachers')
@include('frontend.sections.events')
@include('frontend.sections.testimonial')
@include('frontend.sections.gallery')
@include('frontend.sections.contact')

@endsection
