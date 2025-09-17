<!-- Start Slider -->
<section class="slider position-relative" id="slider">
    <div class="row">
        <div class="col-12">
            <div id="sync1" class="owl-carousel owl-theme">
                @foreach ($sliders as $key => $slider)
                    <!-- Item-1 -->
                    <div class="item imgslider">
                        <img src="{{ $slider->image }}" alt="Slider-Image">
                    </div>
                    <!-- Item-2 -->
                    {{-- <div class="item">
                    <img src="{{ asset('front/images/slider-img-2.jpg') }}" alt="Slider-Image">
                     </div> --}}
                    <!-- Item-3 -->
                    {{-- <div class="item">
                    <img src="{{ asset('front/images/slider-img-3.jpg') }}" alt="Slider-Image">
                    </div> --}}
                    <!-- Item-4 -->
                    {{-- <div class="item">
                    <img src="{{ asset('front/images/slider-img-4.jpg') }}" alt="Slider-Image">
                    </div> --}}
                @endforeach
            </div>
        </div>
    </div>
                    {{-- <div class="slider-icons">
                        <ul class="slider-social banner-social">
                            <li><a class="" href="javascript:void(0);"><i class="fab fa-facebook-f"></i> </a></li>
                            <li><a class="" href="javascript:void(0);"><i class="fab fa-twitter"></i> </a></li>
                            <li><a class="" href="javascript:void(0);"><i class="fab fa-linkedin-in"></i> </a></li>
                            <li><a class="" href="javascript:void(0);"><i class="fab fa-instagram"></i> </a></li>
                        </ul>
                    </div> --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div id="sync2" class="owl-carousel owl-theme services-slider wow fadeInUp" data-wow-duration="1s"
                    data-wow-delay="1.5s">
                    @foreach ($sliders as $key => $slider)
                        <!-- Item-1 -->
                        <div class="item">
                            <div class="service-box">
                                <span><i class="{{ $slider->icon }}"></i></span>
                                <h4 class="my-3">{{ $slider->title }}</h4>
                                <p>{{ strip_tags($slider->description) }}</p>
                            </div>
                        </div>
                    @endforeach
                    {{--
                    <!-- Item-2 -->
                    <div class="item">
                        <div class="service-box">
                            <span><i class="fa fa-star"></i></span>
                            <h4 class="my-3">Kitchen Panels</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc mauris arcu.</p>
                        </div>
                    </div>
                    <!-- Item-3 -->
                    <div class="item">
                        <div class="service-box">
                            <span><i class="fa fa-globe"></i></span>
                            <h4 class="my-3 ">Living Rooms</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc mauris arcu.</p>
                        </div>
                    </div>
                    <!-- Item-4 -->
                    <div class="item">
                        <div class="service-box">
                            <span><i class="fa fa-chess-rook"></i></span>
                            <h4 class="my-3 ">Dining Rooms</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc mauris arcu.</p>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
                    {{-- <div class="service-image">
                        <img src="{{ asset('front/images/service.jpg') }}" alt="Service">
                </div> --}}
    </div>
</section>
<!-- End Slider -->
