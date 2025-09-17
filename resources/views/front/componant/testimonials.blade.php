<section class="our-clients" id="testimonials">
    <div class="container">
        <div class="row wow fadeInUp" data-wow-duration="1.5s">
            <div class="col-12 text-center">
                <div class="heading-area">
                    {{-- <span class="sub-heading mb-2">Lorem ipsum dolor sit amet,</span> --}}
                    <h4 class="heading main-font">{{ __('words.Our_Clients_Reivews') }}<span class="d-block"></span></h4>
                </div>
            </div>
            <div class="testimonial-owl owl-testimonial owl-carousel owl-theme">
               @foreach ( $testimonials as $testimonial )


                <!-- Item-1 -->
                <div class="item">
                    <div class="testimonial-box">
                        <div class="quote_box">
                            <i class="fas fa-quote-right quote"></i>
                        </div>
                        <p class="info infot_margin text">{{ strip_tags($testimonial->description) }}</p>

                        <div class="testimonial_img">
                            <img src="{{ $testimonial->image }}" alt="testimonial picture">
                                {{-- @php
                                dd($testimonial);
                                @endphp --}}
                        </div>
                        <div class="text1">
                            <p class="testimonial_name">{{ $testimonial->title }}</p>
                            {{-- <p class="info text-red">Businessman</p> --}}
                        </div>
                    </div>
                </div>
                @endforeach
                <!-- Item-2 -->
                {{-- <div class="item">
                    <div class="testimonial-box">
                        <div class="quote_box">
                            <i class="fas fa-quote-right quote"></i>
                        </div>
                        <p class="text info infot_margin">Proin sagittis elementum odio, sed blandit sapien mattis sed.
                            Mauris ut scelerisque risus. Donec pretium nulla ullamcorper sem maximus, et vulputate sem
                            malesuada.</p>
                        <div class="testimonial_img">
                            <img src="{{ asset('front/images/03.jpg') }}" alt="testimonial picture">
                        </div>
                        <div class="text1">
                            <p class="testimonial_name">Kate Marasisa</p>
                            <p class="info text-red">Interior Designer</p>
                        </div>
                    </div>
                </div> --}}
                <!-- Item-3 -->
                {{-- <div class="item">
                    <div class="testimonial-box">
                        <div class="quote_box">
                            <i class="fas fa-quote-right quote"></i>
                        </div>
                        <p class="text info infot_margin">Proin sagittis elementum odio, sed blandit sapien mattis sed.
                            Mauris ut scelerisque risus. Donec pretium nulla ullamcorper sem maximus, et vulputate sem
                            malesuada.</p>

                        <div class="testimonial_img">
                            <img src="{{ asset('front/images/02.jpg') }}" alt="testimonial picture">
                        </div>
                        <div class="text1">
                            <p class="testimonial_name">Sam Billings</p>
                            <p class="info text-red">Company Owner</p>
                        </div>
                    </div>
                </div> --}}
                <!-- Item-4 -->
                {{-- <div class="item">
                    <div class="testimonial-box">
                        <div class="quote_box">
                            <i class="fas fa-quote-right quote"></i>
                        </div>
                        <p class="info infot_margin">Proin sagittis elementum odio, sed blandit sapien mattis sed.
                            Mauris ut scelerisque risus. Donec pretium nulla ullamcorper sem maximus, et vulputate sem
                            malesuada.</p>
                        <div class="testimonial_img">
                            <img src="{{ asset('front/images/01.jpg') }}" alt="testimonial picture">
                        </div>
                        <div class="text1">
                            <p class="testimonial_name">Daniel Bryan</p>
                            <p class="info text-red">Designer</p>
                        </div>
                    </div>
                </div> --}}


            </div>
        </div>
    </div>
</section>
