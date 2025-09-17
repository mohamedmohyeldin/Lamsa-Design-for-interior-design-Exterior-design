<section class="portfolio-section ui-block-05" id="portfolio">

    <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner text-center">
            <!-- Item-1 -->
            <div class="carousel-item active">
                <img src="{{ $project->image }}" alt="image">
            </div>
            @if($project->image1)
            <div class="carousel-item">
                <img src="{{ $project->image1 }}" alt="image">
            </div>
            @endif
            @if($project->image2)
            <div class="carousel-item">
                <img src="{{ $project->image2 }}" alt="image">
            </div>
            @endif
            @if($project->image3)
            <div class="carousel-item">
                <img src="{{ $project->image3 }}" alt="image">
            </div>
            @endif
            @if($project->image4)
            <div class="carousel-item">
                <img src="{{ $project->image4 }}" alt="image">
            </div>
            @endif
        </div>
        <!-- Navigation -->
        <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"
                style="background-color: #2d3567;border-radius: 50%;width: 40px;"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"
                style="background-color: #2d3567;border-radius: 50%;width: 40px;"></span>
            <span class="sr-only">Next</span>
        </a>

        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-auto gallery-read-more">
                    <a href="{{ route('gallery') }}" role="button" type="button"
                        class="view-more rounded-pill container">{{ __('words.back_to_projects') }}</a>
                </div>
            </div>
        </div>

    </div>
</section>
