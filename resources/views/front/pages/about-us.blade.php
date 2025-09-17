@extends('front.layouts.master')
@section('content')


@include('front.componant.breadcrumb', (['name'=> __('words.about-us')]))



@include('front.componant.about')

@include('front.componant.mission-vision')

@include('front.componant.team')

@endsection
