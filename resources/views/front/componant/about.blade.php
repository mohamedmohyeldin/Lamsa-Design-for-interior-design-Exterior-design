<section class="about" id="about">
    <div class="container">
        <!--Heading-->
        <div class="row text-justify">
            <div class="col-12 col-md-10 col-lg-8 offset-md-1 offset-lg-2 wow zoomIn heading-area"
                data-wow-duration="1s" data-wow-delay=".1s">
                <h3 class="heading text-center">{{ $about->title }}</h3>
                <p class="text text-justify" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}">{{ strip_tags($about->description) }}</p>
            </div>
        </div>
        <!-- App Detail -->
        <div class="row align-items-justify">
            <div class="col-lg-5 wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".5s">
                @foreach ($features as $key => $feature)
                @if ($key % 2 == 0)
                <div class="row app-feature equal-margin" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}">
                    <div class="col-12 col-lg-3 p-lg-0" >
                        <h5 class="number" >{{ $feature->icon }}</h5>
                    </div>
                    <div class="col-12 col-lg-9 p-lg-0">
                        <h4 class="my-3">{{ $feature->title }}</h4>
                        <p>{{ strip_tags($feature->description) }}</p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

            <div class="col-lg-2 wow fadeInUp" data-wow-duration="1s" data-wow-delay="1s"></div>

            <div class="col-lg-5 wow fadeInRight" data-wow-duration="1s" data-wow-delay=".5s">
                @foreach ($features as $key => $feature)
                @if ($key % 2 != 0)
                <div class="row app-feature equal-margin" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}">
                    <div class="col-12 col-lg-3 p-lg-0">
                        <h5 class="number">{{ $feature->icon }}</h5>
                    </div>
                    <div class="col-12 col-lg-9 p-lg-0">
                        <h4 class="my-3">{{ $feature->title }}</h4>
                        <p>{{ strip_tags($feature->description) }}</p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>

        </div>
        <!-- Quote Btn -->
        <div class="row text-justify">
            <div class="col-12 wow slideInUp" data-wow-duration="1s" data-wow-delay=".5s">
                <div class="quote-btn">
                    @if(request()->routeIs('home'))
                    {{-- <p>Lorem ipsum dolor sit amet</p> --}}
                    {{-- <h4>Let us build your kitchen!</h4> --}}
                    <a href="{{route('about-us') }}" class="btn btn-medium btn-rounded btn-green">{{ __('words.more_details') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
