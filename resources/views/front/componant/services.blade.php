<!-- Start ui-block-12 -->
<section class="bg-light-gray team-sec ui-block-12">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="main-title wow fadeIn" data-wow-delay="300ms">

                    <h2>{{ __('words.our_services') }}</h2>
                    {{-- <p>Curabitur mollis bibendum luctus. Duis suscipit vitae dui sed suscipit. Vestibulum auctor
                        nunc
                        vitae diam eleifend, in maximus metus sollicitudin. Quisque vitae sodales lectus. Nam porttitor
                        justo sed mi finibus, vel tristique risus faucibus. </p> --}}
                </div>
            </div>
        </div>
        <div class="row text-center">
            @foreach ($services as $service)

            <div class="col-lg-4 col-md-6 col-sm-12 mb-xs-2rem">
                <div class="box-team">
                    <div class="team-data-img wow fadeIn" data-wow-delay="350ms">
                        <a href="{{ route('sub-services', $service->id) }}">
                            <div class="team-img">

                                <img src="{{ $service->image }}" alt="team" class="img-responsive" data-no-retina>

                                <div class="first-color overlay center-block">
                                    {{-- <ul class="team-social white-bg">
                                        <li><a href="javascript:void(0)" class="facebook-bg-hvr"><i
                                                    class="lni-facebook-filled" aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:void(0)" class="twitter-bg-hvr"><i
                                                    class="lni-twitter-filled" aria-hidden="true"></i></a></li>
                                        <li><a href="javascript:void(0)" class="google-bg-hvr"><i
                                                    class="lni-google-plus" aria-hidden="true"></i></a></li>
                                    </ul> --}}
                                    <h4 class="text-white font-weight-normal mt-4 text-capitalize">{{ $service->title }}
                                    </h4>
                                </div>
                            </div>
                        </a>
                        <div>
                            {{-- <h4 class="color-black font-weight-normal mt-4 text-capitalize">Characterization Table
                            </h4> --}}
                            {{-- <p class="color-light-grey font-weight-light designation text-capitalize">
                                Creative Head
                            </p> --}}
                        </div>
                    </div>
                </div>
            </div>


            @endforeach
        </div>
    </div>

    <div class="quote-btn">
        @if (request()->routeIs('home'))
        <a href="{{ route('services') }}" class="btn btn-medium btn-rounded btn-green">{{ __('words.more_details') }}</a>
        @endif
    </div>
</section>
<!-- End ui-block-12 -->
