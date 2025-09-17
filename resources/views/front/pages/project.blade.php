@extends('front.layouts.master')
@section('content')


@include('front.componant.breadcrumb', (['name'=> __('words.gallery')]))


@include('front.componant.project')

@endsection
