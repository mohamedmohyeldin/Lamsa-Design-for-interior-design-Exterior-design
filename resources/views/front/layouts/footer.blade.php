<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s" dir="{{ app()->getlocale() == 'ar' ? 'rtl' : '' }}">
    <div class="container py-5 footer-section">

        <!--Logo Default-->
        {{-- <img src="{{ asset('front/images/logo-white.png') }}" title="logo" alt="logo" class="logo-footer"> --}}
        <div class="row g-5">
            <div class="col-lg-3 col-md-6" id="logo-description">
                <a href="{{ route('home') }}" title="Logo" class="logo">
                    <img src="{{ settings()->footer_img }}" title="logo" alt="logo" class="logo-footer">
                </a>
                <p class="text-justify description">{!! settings()->footer_description !!}</p>
                {{-- <div class="position-relative mx-auto" style="max-width: 400px;">

                </div> --}}
            </div>
            <div class="col-lg-3 col-md-6" id="contact-details">
                <h4 class="text-light mb-4 pt-3">{{ __('words.address') }}</h4>
                <p class="mb-2" dir="{{ app()->getlocale()=='ar' ? 'rtl' : '' }}"><i class="fa fa-map-marker-alt me-3"></i>{{ settings()->address }}</p>
                <p class="mb-2" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}"><i class="fa fa-phone me-3"></i><a
                        href="tel:{{ settings()->contact()->active()->where('type', 'mobile')->first()->contact }}"
                        class="Blondie" style="direction: ltr; unicode-bidi: embed;">
                        {{ settings()->contact()->active()->where('type', 'mobile')->first()->contact }}
                    </a></p>
                <p class="mb-2" dir="{{ app()->getlocale()=='ar' ? 'rtl' : '' }}"><i><a class="mail"
                            href="mailto:{{ settings()->contact()->active()->where('type', 'email')->first()->contact }}">
                            <i class="fa fa-envelope {{ app()->getLocale() == 'en' ? 'me-3' : 'ms-3' }}"></i>
                            {{ settings()->contact()->active()->where('type', 'email')->first()->contact }}
                        </a></i></p>
                <div class="d-flex justify-content-center align-items-center pt-2 social-media-icon">

                    @foreach ($contacts as $contact)
                    @if ($contact->type == 'social')

                    <a class="btn btn-outline-light btn-social" href="{{ $contact->contact }}">
                        <i class="{{ $contact->icon }}"></i></a>

                    @endif
                    @endforeach

                    {{-- <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-pinterest"></i></a>
                    <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a> --}}
                </div>
            </div>
            <div class="col-lg-3 col-md-6 pt-5" id="working-hours">
                <h4 class="text-light mb-4">{{ __('words.opening-hours') }}</h4>
                <h6 class="text-light">{{ __('words.monday-friday:') }}</h6>
                <p class="mb-4">{{ __('words.time_monday_friday') }}</p>
                <h6 class="text-light">{{ __('words.saturday-sunday:') }}</h6>
                <p class="mb-0">{{ __('words.time_sturday_sunday') }}</p>
            </div>
            <div class="col-lg-3 col-md-6 pt-5" id="service-links">
                <h4 class="text-light mb-4">{{ __('words.services') }}</h4>
                <a class="btn btn-link" href="">{{ __('words.executing_finishes') }}</a>
                <a class="btn btn-link" href="">{{ __('words.characterization_table') }}</a>
                <a class="btn btn-link" href="">{{ __('words.external_design') }}</a>
                <a class="btn btn-link" href="">{{ __('words.interior_design') }}</a>
                <a class="btn btn-link" href="">{{ __('words.commercial_design') }}</a>
                <a class="btn btn-link" href="">{{ __('words.design_executive_plans') }}</a>
            </div>
            {{-- <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Newsletter</h4>
                <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                <div class="position-relative mx-auto" style="max-width: 400px;">
                    <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                    <button type="button"
                        class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                </div>
            </div> --}}
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-12 text-center text-md-start mb-3 mb-md-0" style="font-size: 14px !important;">
                    <a class="border-bottom" href="#">{{ settings()->copyrights }}</a>
                </div>
                {{-- <div class="col-md-6 text-center text-md-end copyright-font" style="font-size: 14px !important;">
                    {{ __('words.Designed_&_Developed_By' ) }} <a class="border-bottom"
                        href="https://marwan.tech/ar/service-request">{{ __('words.Marwan Group_©_2024') }}</a>
                </div> --}}
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- jquery & Ajax link -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<!-- JavaScript -->
<script src="{{ asset('front/vendor/js/bundle.min.js') }}"></script>
<!-- Plugin Js -->
<script src="{{ asset('front/vendor/js/morphext.min.js') }}"></script>
<script src="{{ asset('front/vendor/js/jquery.appear.js') }}"></script>
<script src="{{ asset('front/vendor/js/jquery.fancybox.min.js') }}"></script>
<script src="{{ asset('front/vendor/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('front/vendor/js/wow.min.js') }}"></script>
<script src="{{ asset('front/vendor/js/jquery.cubeportfolio.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.6.0/js/all.min.js"></script>
<script src="{{ asset('front/vendor/js/plugins.js') }}"></script>
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script> --}}

<!-- Map JS -->
{{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB4fusEY9kSwNHgtK8KOgyoTsyP5Tb2NXo"></script> --}}
<script src="{{ asset('front/js/map.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
@include('front.includes.alerts.success')
@include('front.includes.alerts.errors')



<!-- CUSTOM JS -->
<script src="{{ asset('front/vendor/js/contact_us.js') }}"></script>
<script src="{{ asset('front/js/script.js') }}"></script>
@stack('script')
</body>

</html>
