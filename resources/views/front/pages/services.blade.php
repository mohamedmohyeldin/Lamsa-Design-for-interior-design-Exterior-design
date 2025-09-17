@extends('front.layouts.master')
@section('content')


@include('front.componant.breadcrumb',(['name'=> __('words.services')]))

@include('front.componant.services')


@include('front.componant.counter')

@include('front.componant.test')

@endsection
