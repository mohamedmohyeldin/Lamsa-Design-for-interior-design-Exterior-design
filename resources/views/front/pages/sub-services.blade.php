@extends('front.layouts.master')
@section('content')


@include('front.componant.breadcrumb',(['name'=> __('words.sub-services')]))

@include('front.componant.sub-service')

@endsection
