    <div class="container-fluid about-section">
        <div class="row g-0 align-items-stretch">
                <!-- Left Content -->
                <div class="col-lg-6 about-left d-flex flex-column justify-content-center">
                    <small>{{ $about['subtitle'] ?? '' }}</small>
                    <h1>{{ $about['title'] ?? '' }}</h1>
                    <p>{{ $about['description'] ?? '' }}    
                    </p>
                </div>

                <!-- Right Image -->
                <div class="col-lg-6 about-right">
                    {{-- <img src="{{ asset('images/group.png')}}"alt="Finance Team"> --}}
                    
                    @if(!empty($about['image']))
                        <div class="mt-2">
                            <img src="{{ asset('uploads/about/'.$about['image']) }}" 
                                alt="Finance Team">
                        </div>
                    @endif


                </div>

        </div>
    </div>