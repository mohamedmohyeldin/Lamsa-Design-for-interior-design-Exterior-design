<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    <!-- Author -->
    <meta name="author" content="Themes Industry">
    <!-- Description -->
    <meta name="description"
        content="A Leading Company Specialized In The Field Of Urban Planning, Architectural Design, Interior Design, And The Furniture Industry. The Company Was Built On The Basis Of Customer Trust, Which Is The Cornerstone.">
    <!-- Page Title -->
    <title>Lamsa Design</title>
    <!-- Favicon -->
    <link href="{{ settings()->logo }}" rel="icon">
    <!-- Bundle -->
    <link rel="stylesheet" href="{{ asset('front/vendor/css/bundle.min.css') }}">
    <!-- Revolution Slider CSS Files -->
    <link rel="stylesheet" href="{{ asset('front/vendor/css/revolution-settings.min.css') }}">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Plugin Css -->
    <link href="{{ asset('front/vendor/css/LineIcons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('front/vendor/css/jquery.fancybox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('front/vendor/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('front/vendor/css/wow.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('front/vendor/css/cubeportfolio.min.css') }}">
    <link href="{{ asset('front/css/line-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('front/vendor/css/elements.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/css/fontawesome.min.css" rel="stylesheet">

    <!-- jquery Css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Style Sheet -->
    @if (App::isLocale('ar'))
    <link href="{{ asset('front/css/stylertl.css') }}" rel="stylesheet">
    @else
    <link href="{{ asset('front/css/style.css') }}" rel="stylesheet">
    @endif
    @stack('css')
    {{--
    <link href="{{ asset('front/css/custom.css') }}" rel="stylesheet"> --}}
</head>

<body data-spy="scroll" data-target=".navbar" data-offset="90">

    <!-- Start Loader -->
    <div class="loader1">
        <div class="loader-inner">
            <div id="preloader">
                <div id="loader"></div>
            </div>
        </div>
    </div>
    <!-- End Loader -->

    <!-- Start Header -->
    <header>
        <!--Navigation-->
        <nav class="navbar navbar-top-default navbar-expand-lg navbar-simple nav-line">
            <div class="container">
                <a href="{{ route('home') }}" title="Logo" class="logo">
                    <!--Logo Default-->
                    <img src="{{ settings()->logo }}" title="logo" alt="logo" class="logo-default">
                </a>

                <!--Nav Links-->

                {{-- wow fadeInDown --> has been removed from navbar-nav ml-auto to make it visible always--}}
                <div class="collapse navbar-collapse" id="megaone">
                    <div class="navbar-nav ml-auto">
                        <a class="nav-link line" href="{{ route('home') }}">{{ __('words.home') }}</a>
                        <a class="nav-link line" href="{{ route('about-us') }}">{{ __('words.about-us') }}</a>
                        <a class="nav-link line" href="{{ route('gallery') }}">{{ __('words.gallery') }}</a>
                        <a class="nav-link line" href="{{ route('services') }}">{{ __('words.services') }}</a>
                        <a class="nav-link line" href="{{ route('contact-us') }}">{{ __('words.contact-us') }}</a>
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a class="nav-link line {{ LaravelLocalization::getCurrentLocaleNative() == $properties['native'] ? 'd-none' : '' }}"
                            rel="alternate" hreflang="{{ $localeCode }}"
                            href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                            @if ($localeCode == 'en')
                            <span class="navi-text">{{ __('words.english') }}</span>
                            @elseif ($localeCode == 'ar')
                            <span class="navi-text">{{ __('words.arabic') }}</span>
                            @else
                            <span class="navi-text">{{ $properties['native'] }}</span>
                            @endif
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!--Side Menu Button-->
            <div class="navigation-toggle">
                <ul class="slider-social toggle-btn my-0">
                    <li>
                        <a href="javascript:void(0);" class="sidemenu_btn" id="sidemenu_toggle">
                            <span></span>
                            <span></span>
                            <span></span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!--Side Nav-->
        <div class="side-menu hidden">
            <div class="inner-wrapper">
                <span class="btn-close" id="btn_sideNavClose"><i></i><i></i></span>
                <a href="{{ route('home') }}" title="Logo" class="logo side-logo">
                    <!--Logo Default-->
                    <img src="{{ settings()->footer_img }}" alt="logo">
                </a>
                <nav class="side-nav w-100">
                    <ul class="navbar-nav side-navbar">
                        <li class="nav-item">
                            <a class="nav-link line" href="{{ route('home') }}">{{ __('words.home') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link line" href="{{ route('about-us') }}">{{ __('words.about-us') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link line" href="{{ route('gallery') }}">{{ __('words.gallery') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link line" href="{{ route('services') }}">{{ __('words.services') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link line" href="{{ route('contact-us') }}">{{ __('words.contact-us') }}</a>
                        </li>

                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a class="nav-link line {{ LaravelLocalization::getCurrentLocaleNative() == $properties['native'] ? 'd-none' : '' }}"
                            hreflang="{{ $localeCode }}"
                            href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                            @if ($localeCode == 'en')
                            <span class="navi-text">{{ __('words.english') }}</span>
                            @elseif ($localeCode == 'ar')
                            <span class="navi-text">{{ __('words.arabic') }}</span>
                            @else
                            <span class="navi-text">{{ $properties['native'] }}</span>
                            @endif
                            </span>
                        </a>
                        @endforeach
                    </ul>
                </nav>

                {{-- <div class="side-footer w-100">
                    <ul class="social-icons-simple">
                        <li><a class="social-icon" href="javascript:void(0)"><i class="fab fa-facebook-f"></i> </a>
                        </li>
                        <li><a class="social-icon" href="javascript:void(0)"><i class="fab fa-twitter"></i> </a> </li>
                        <li><a class="social-icon" href="javascript:void(0)"><i class="fab fa-linkedin-in"></i> </a>
                        </li>
                        <li><a class="social-icon" href="javascript:void(0)"><i class="fab fa-instagram"></i> </a> </li>
                    </ul>
                    <p>&copy; 2023 MegaOne. Made With Love by Themesindustry</p>
                </div> --}}
            </div>
        </div>
        <a id="close_side_menu" href="javascript:void(0);"></a>
    </header>
    <!-- End Header -->
