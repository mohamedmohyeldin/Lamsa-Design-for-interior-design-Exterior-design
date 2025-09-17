<section id="about" class="scrollspy-section padding-xlarge">
    <div class="container">
        <div class="row">

            <div class="col-md-12">

                <div class="section-header">
                    <h2 class="section-title" style="color: #2d3567">{{ $service->title }}</h2>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-md-7 col-sm-7">
                <figure class="jarallax-keep-img">
                    <img src="{{ $service->image }}" alt="about us" class="jarallax-img single-image">
                </figure>
            </div>
            <div class="col-md-5 col-sm-5 description text-lead">
                <p style="color: #2d3567;">{!! $service->description !!}</p>
                {{-- <i>{!!$service->description!!}</i> --}}
            </div>

        </div>

    </div>
</section>
