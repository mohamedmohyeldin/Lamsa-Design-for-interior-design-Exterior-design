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
