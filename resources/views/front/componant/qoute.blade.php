<section class="booking-area jarallax-keep-img" style="background-image: url('{{$second_separator->image}}');
      background-repeat: no-repeat;
      width: 100%;">
    <!-- Quote Btn -->
    <div class="row text-center">
        <div class="col-12">
            <div class="quote-btn">
                {{-- <p>Lorem ipsum dolor sit amet</p> --}}
                <h4>{{ $second_separator->title }}</h4>
                <a href="{{ route('contact-us') }}" class="btn btn-medium btn-rounded btn-white">{{ __('words.Get-A-Quote') }}</a>
            </div>
        </div>
    </div>
</section>
