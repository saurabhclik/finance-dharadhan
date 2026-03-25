
<section class="why-section">
            <div class="container">
                    <div class="row align-items-center">
                       <div class="col-lg-6">
                            <div class="d-flex flex-wrap justify-content-between">

                            @if(!empty($finance['stats']))
                            @foreach($finance['stats'] as $index => $stat)
                                <div class="stat-box box-{{ $index + 1 }}">
                                    <div class="stat-number">
                                        {{ $stat['number'] ?? '0' }}
                                    </div>
                                    <div class="stat-text">
                                        {{ $stat['text'] ?? '' }}
                                    </div>
                                </div>
                            @endforeach
                            @endif

                            </div>
                        </div>

                        <!-- RIGHT SIDE image-->
                        <div class="col-lg-6 why-content ps-lg-5">
                            <h1>{{ old('heading', $finance['heading'] ?? '') }}

                            </h1>
                            <p>{{ $finance['description'] ?? '' }}
                            </p>
                        </div>

                    </div>
            </div>
    </section>