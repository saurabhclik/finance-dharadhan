<section class="hero">
            <div class="container">
                <div class="row align-items-center">

                    <!-- Left Content -->
                    <div class="col-lg-6 hero-content">
                        <h1>{{ $site['heading'] ?? 'Your Trusted Partner for Financial Success' }}</h1>
                        <p>
                            {{ $site['description'] ?? '
Empowering individuals and businesses with smart lending solutions. Experience fast approvals, transparent processes, and personalized financial guidance every step of the way.' }}
                        </p>

                       <div class="mt-4">
                        <a href="{{ $site['button1_url'] ?? '' }}" class="btn btn-white me-3">
                            {{ $site['button1_text'] ?? '' }}
                        </a>
                        <a href="{{ $site['button2_url'] ?? 'Empowering individuals and businesses with smart lending solutions. Experience fast approvals, transparent processes, and personalized financial guidance every step of the way.' }}" class="btn btn-dark-custom">
                            {{ $site['button2_text'] ?? '' }}
                        </a>
                    </div>

                    </div>

                    <!-- Right Image -->
                    <div class="col-lg-6 text-center mt-5 mt-lg-0">
                        <img 
    src="{{ !empty($site['hero_image']) 
            ? asset('uploads/hero/'.$site['hero_image']) 
            : asset('images/17.png') }}"class="couple-img">


                    </div>

                </div>

            </div>
            </div>
            <div class="wave">
                <svg viewBox="0 0 1440 170" preserveAspectRatio="none">
                    <path d="M0,100
                C300,160 450,20 720,80
                C1000,140 1200,20 1440,100
                L1440,180
                L0,180
                Z" fill="#FFFFFF">
                    </path>
                </svg>
            </div>
    </section>