<!-- Start Inner Page -->
<section class="main" id="main">
    <!-- Content -->
    <div class="blog-content">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-12">
                    <!-- Start Heading Section -->
                    <div class="standalone-area">
                        <!-- First-Row -->
                        <div class="row standalone-row align-items-center no-gutters">
                            <div class="col-lg-6">
                                <div class="blog-image wow hover-effect fadeInLeft text-center text-lg-left">
                                    <img src="{{$our_vision->image}}" alt="image">
                                </div>
                            </div>
                            <div class="col-lg-6 stand-img-des">
                                <div class="d-inline-block">
                                    <h2 class="heading-text text-left vision-title">{{ $our_vision->title }}</h2>
                                    <p class="para_text text-left vision-description">{{strip_tags($our_vision->description)}}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Second-Row -->
                        <div class="row standalone-row align-items-center no-gutters">
                            <div class="col-lg-6 order-lg-2">
                                <div class="blog-image wow hover-effect fadeInRight text-center text-lg-right">
                                    <img src="{{$our_mission->image}}" alt="image">
                                </div>
                            </div>
                            <div class="col-lg-6 stand-img-des">
                                <div class="d-inline-block">

                                    <h2 class="heading-text text-left mission-title">{{ $our_mission->title }}</h2>
                                    <p class="para_text text-left mission-description">{{ strip_tags($our_mission->description) }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- End Heading Section -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Inner Page -->
