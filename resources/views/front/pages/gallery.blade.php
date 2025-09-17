@extends('front.layouts.master')
@section('content')


@include('front.componant.breadcrumb', (['name'=> __('words.gallery')]))

@include('front.componant.gallery')

@include('front.componant.testimonials')

@endsection
