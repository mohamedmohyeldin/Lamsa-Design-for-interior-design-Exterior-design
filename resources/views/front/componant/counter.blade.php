<section id="counters" class="bg-counters pt-5 jarallax-keep-img" style="background-image: url('{{$counter_page->image}}');
      background-repeat: no-repeat;
      width: 100%;">
    <div class="container">
        <div class="row align-items-center text-center">
            <div class="col-lg-4 col-md-4">
                <div class="counters">
                    @foreach ($counters as $counter)
                    @if($counter->id == 1)
                    <h2 class="count">{{ $counter->number }}</h2>
                    <h4>{{ $counter->title }}</h4>
                    @endif
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 col-md-4 py-5 py-md-0">
                <p class="center-para">{{ strip_tags($counter_page->title) }}</p>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-4 bottom10">
                <div class="counters">
                    @foreach ($counters as $counter)
                    @if($counter->id == 2)
                    <h2 class="count" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : '' }}">{{ $counter->number }}</h2>
                    <h4>{{ $counter->title }}</h4>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
