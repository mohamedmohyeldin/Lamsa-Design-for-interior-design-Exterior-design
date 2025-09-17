{{-- <section class="bg-light-black" id="client">
    <h2 class="d-none">hidden</h2>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!--Client Slider-->
                <div class="owl-carousel partners-slider">
                    @foreach ($clients as $key => $client)


                    <!--Item-->
                    <div class="logo-item"><img style="height: 100px"  alt="client-logo" src="{{$client->image}}"></div>
                    @endforeach
            </div>
        </div>
    </div>
</section> --}}


<!-- Start brands Area -->
<section class="brands-area pb-60 pt-60">
    <div class="container-fluid">
    <div class="container no-padding">
        <div class="brand-wrap">
            <div class="row align-items-center active-brand-carusel justify-content-start no-gutters">

                @foreach ($clients as $key => $client)
                    <div class="col single-brand">
                        <img class="mx-auto" style="height: 100px" src="{{ $client->image }}">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    </div>
</section>
<!-- End brands Area -->
