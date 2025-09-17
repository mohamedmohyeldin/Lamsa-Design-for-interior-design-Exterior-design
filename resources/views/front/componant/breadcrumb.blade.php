<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn jarallax-keep-img" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h2 class="display-4 text-white animated slideInDown mb-4" style="padding-top:4rem; z-index:999">{{ $name }}</h2>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                @if(app()->getLocale()=='en')
                <li class="breadcrumb-item"><a href="{{ route('home') }}">{{__('words.home')}}</a></li>
                <li class="breadcrumb-item active fw-bold" aria-current="page">{{ $name }}</a></li>
                @else
                <li class="breadcrumb-item active fw-bold" aria-current="page">{{ $name}}</li>
                <li class="breadcrumb-item fw-bold"><a href="{{ route('home') }}">{{ __('words.home') }}</a></li>
                @endif
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->
@push('css')
<style>
    .page-header {
        background: url({{ settings()->breadcrumb}}) center center no-repeat;
        background-size: cover;
    }



    .page-header .breadcrumb-item a,
    .page-header .breadcrumb-item + .breadcrumb-item::before {
    color: var(--light);
    font-size: 20px !important;
    font-weight: 300 !important;
    text-shadow: -1px 1px #000000;
    height: 20vh;
    }
</style>
@endpush
