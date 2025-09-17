@extends('front.layouts.master')
@section('content')
@include('front.componant.breadcrumb', (['name'=>__('words.contact-us')]))
<!-- Contact Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6 wow fadeInUp text-right" data-wow-delay="0.1s">
                {{-- <h6 class="text-secondary text-uppercase">Get In Touch</h6> --}}
                <h1 class="mb-4 text-color">{{ $contact_us->title }}</h1>
                <p class="mb-4 text-color">{{ strip_tags($contact_us->description) }}
                    {{-- <a href="https://htmlcodex.com/contact-form"></a>. --}}
                </p>

                {{-- {{ strip_tags(settings()->address)}}
                <iframe src="{{ strip_tags(settings()->address)}}"></iframe> --}}

                {{-- <iframe
                src="{{settings()->address}}"></iframe> --}}
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d226.5162725624934!2d46.830917248999526!3d24.71794025653597!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjTCsDQzJzA0LjUiTiA0NsKwNDknNTEuNiJF!5e0!3m2!1sen!2seg!4v1730110490229!5m2!1sen!2seg"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light p-5 h-100 d-flex align-items-center">

                    <form id="contact-form">
                        @csrf
                        @method('POST')
                        <h4 class="text-primary mb-4 text-right" style="color: #2d3567 !important;">{{
                            __('words.Get_In_Touch') }}</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating text-right">
                                    <label for="name">{{ __("words.your_name") }}</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="form-floating">
                                    <label for="email">{{ __('words.your_email') }}</label>
                                    <input type="email" class="form-control" name="email" id="email" required>
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                <div class="form-floating">
                                    <label for="subject">{{ __('words.subject_contact') }}</label>
                                    <input type="text" class="form-control" name="subject" id="subject" required>
                                </div>
                            </div>
                            <div class="col-12 text-right">
                                        <div class="form-floating">
                                            <label for="phone">{{ __('words.phone') }}</label>
                                            <input type="phone" class="form-control" name="phone" id="phone" required>
                                        </div>
                                    </div>
                            <div class="col-12 text-right">
                                <div class="form-floating">
                                    <label for="message">{{ __('words.your_message') }}</label>
                                    <textarea class="form-control" id="message" name="message" style="height: 150px" required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit"
                                    style="font-size: 15px; font-weight:1000;">{{ __('words.send') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->
@endsection

@push('script')
<script>
$('#contact-form').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(e.target);

    $.ajax({
        type: 'post',
        url: "{{ route('contact_post') }}",
        data: formData,
        contentType:false,
        processData:false,
        success:(response) => {
            toastr.options = {
            "closeButton": true,
            "debug":false,
            "newestOnTop": false,
            "progressBar":true,
            "positionClass": "{{ app()->getLocale() == 'ar' ?  'toast-top-left': 'toast-top-right'}}",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
            };
            toastr.success("{{ __('words.message_successfully_send') }}");
            $('#contact-form')[0].reset();
        },
        error: function(response){
            console.log(response);
            var name = $('#form-name').val().trim();
            var email = $('#form-email').val().trim();
            if(!name || !email){
                return;
            }
            toastr.options = {
                "closeButton": true,
                "debug":false,
                "newestOnTop": false,
                "progressBar": true,
                "postionClass": "{{ app()->getLocale() == 'ar' ? 'toast-top-left' : 'toast-top-right' }}",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration":"300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr.success("{{ __('words.message_failed_send') }}");
        }
    });


});
</script>
@endpush
