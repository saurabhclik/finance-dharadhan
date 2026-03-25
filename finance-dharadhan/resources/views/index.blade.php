    @extends('layouts.app')
@section('title', 'Finance Dharadhan' | 'Finance Dharadhan')
@section('content')
    @include('partially/hero')

    <section class="solutions">
        <div class="container">
                <small class="text-primary fw-bold">SOLUTIONS

                </small>
                <h2 class="mt-3">Comprehensive Loan Solutions

                </h2>
                <p class="mt-3 text-muted">
                    Tailored financial products designed to meet your diverse needs
                    with competitive rates and flexible terms
                </p>
            </div>
            <div class="container py-5 bg-white">
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/14.png')}}" alt="">
                            <div class="overlay">
                                <h5>Property Purchase Loan

                                </h5>
                                <p>Flexible personal loans for your financial needs.</p>
                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary"data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                        </div>
                    </div>
                            <a href="#" class="arrow-btn">→</a>
                </div>
            </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/8.png')}}" alt="">
                            <div class="overlay">
                                <h5>Mortgage Loan</h5>
                                <p>Flexible personal loans for your financial needs.</p>
                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                                </div>
                            </div>
                            <a href="#" class="arrow-btn">→</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/9.png')}}" alt="">
                            <div class="overlay">
                                <h5>Personal Loan</h5>

                                <p>Flexible personal loans for your financial needs.</p>

                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary"data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                                </div>
                            </div>
                            <a href="#" class="arrow-btn">→</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/11.png')}}" alt="">
                            <div class="overlay">
                                <h5>Auto / Car Loan</h5>
                                <p>Flexible personal loans for your financial needs.</p>
                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary "data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                                </div>
                            </div>
                            <a href="#" class="arrow-btn">→</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/13.png')}}" alt="">
                            <div class="overlay">
                                <h5>Education Loan</h5>
                                <p>Flexible personal loans for your financial needs.</p>
                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary"data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                                </div>
                            </div>
                            <a href="#" class="arrow-btn">→</a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="loan-card">
                            <img src="{{ asset('images/14.png')}}" alt="">
                            <div class="overlay">
                                <h5>Education Loan</h5>
                                <p>Flexible personal loans for your financial needs.</p>
                                <div class="extra-content d-flex gap-3 mt-3">
                                    <a href="#" class="btn btn-light">Know More</a>
                                    <a href="#" class="btn btn-primary"data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">Apply Now</a>
                                </div>
                            </div>
                            <a href="#" class="arrow-btn">→</a>
                        </div>
                    </div>

                </div>
        </div>
    </section>

    <button type="button" class="button btn-primary">View More</button>

    <section class="hero-section bg-white py-5">
        <div class="container">
            <div class="row align-items-center text-center text-lg-start">

                    <!-- LEFT IMAGE -->
                    <div class="col-lg-3 mb-4 mb-lg-0 text-center">
                        <div class="left-image"> 
                            {{-- <img src="{{ asset('images/2.png')}}"class="img-fluid hero-img" alt="Left Image"> --}}
                        
                          @if(!empty($hero['left_image']))
                                <img src="{{ asset('uploads/hero/'.$hero['left_image']) }}" class="img-fluid hero-img" alt="Left Image">
                            @endif
                    </div>
                </div>

                    <div class="col-lg-6">
                        <p class="top-text">
                            {{ $hero['top_text'] ?? '' }}
                        </p>
                       <h1 class="main-heading" style="width: 450px; color: #333; font-size: 36px; text-align: center;">
    {{ $hero['heading'] ?? '' }}
</h1>

                        <p class="description">
                        {{ $hero['description'] ?? '' }}
                        </p>
                    </div>

                    <!-- RIGHT IMAGE -->
                    <div class="col-lg-3 mt-4 mt-lg-0 text-center">
                        <div class="right-image">
                            {{-- <img src="{{ asset('images/1.png')}}"class="img-fluid hero-img" alt="Left Image"> --}}
                
                          @if(!empty($hero['right_image']))
                                <img src="{{ asset('uploads/hero/'.$hero['right_image']) }}" class="img-fluid hero-img" alt="Left Image">
                
                            @endif 
                            

                    </div>
            </div>
        </div>
    </section>

    <section class="emi-section py-5">
        <div class="container">
                <div class="text-center mb-5">
                    <button class="pill active-pill">
                        <i class="bi bi-calculator me-2"></i>
                        <a href="#" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#exampleModal">Calculate monthly EMI</a>
                    </button>
                    <button class="pill">
                        <i class="bi bi-hand-thumbs-up me-2"></i> <a href="#" class="btnn"
                            data-bs-toggle="modal" data-bs-target="#exampleModal"> Know your Eligibility</a>
                    </button>
                    <button class="pill">
                        <i class="bi bi-house-door me-2"></i><a href="#" class="btnn" data-bs-toggle="modal"
                            data-bs-target="#exampleModal"> Calculate home buying budget</a>
                    </button>
                    <button class="pill">
                        <i class="bi bi-arrow-repeat me-2"></i><a href="#" class="btnn" data-bs-toggle="modal"
                            data-bs-target="#exampleModal"> Calculate home Refinance Loan</a>
                    </button>
                </div>
                <div class="row-12">
                <div class="row align-items-center">
                        <div class="col-lg-4 mb-4">
                            <div class="calculator-box">
                                <label>Loan Amount (₹)</label>
                                <div class="range-value">₹500000</div>
                                <input type="range" class="form-range">
                                
                                <div class="d-flex justify-content-between small mt-1">
                                    <span>₹1 Lakhs</span>
                                    <span>₹10 Crore</span>
                                </div>

                                <label class="mt-4">Tenure (Years)</label>
                                <div class="range-value">22</div>
                                <input type="range" class="form-range"style=color:red;>

                                <div class="d-flex justify-content-between small mt-1">
                                    <span>1</span>
                                    <span>30</span>
                                </div>

                                <label class="mt-4">Interest Rate (% P.A.)</label>
                                <div class="range-value">7.65 %</div>
                                <input type="range" class="form-range custom-range">

                                <div class="d-flex justify-content-between small mt-1">
                                    <span>0.5%</span>
                                    <span>15%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4 text-center">
                            <div class="result-card">
                                <h6>Monthly Home Loan EMI</h6>
                                <h1 class="emi-amount">₹5,48,281</h1>
                                <div class="d-flex justify-content-between px-3 mt-3">
                                    <div>
                                        <small>Total Interest</small>
                                        <p>₹7,48,07,993</p>
                                    </div>
                                    <div>
                                        <small>Principal Amount</small>
                                        <p>₹7,48,07,993</p>
                                    </div>
                                </div>
                                <button class="apply-btn">Apply Now</button>
                            </div>
                            <p class="note mt-4 text-start">
                                <strong>Note:</strong><br>
                                These calculators are provided only as general self-help Planning Tools.
                                Results depend on many factors, including the assumptions you provide.
                                We do not guarantee their accuracy, or applicability to your circumstances.
                                NRIs should input net income.
                            </p>
                        </div>
                        <!-- RIGHT IMAGE -->
                        <div class="col-lg-2 text-center">
                            <img src="{{ asset('images/15.png')}}"class="girl-img">
                        </div>
                    </div>
        </div>
    </section>

    <section class="why-section py-5"style=background-color:#FFFFFF;>
        <div class="container text-center">
                <h2 class="main-title">W{{ $why['title'] ?? '' }}</h2>
                <p class="sub-text">
                  {{ $why['subtitle'] ?? '' }}
                </p>
                    <div class="row mt-5 g-4">

    @if(!empty($why['features']))
        @foreach($why['features'] as $feature)
            <div class="col-md-4">
                <div class="feature-box">

                    <div class="icon-box">
                        <i class="{{ $feature['icon'] ?? 'bi bi-star' }}"></i>
                    </div>

                    <h6>
                        {{ $feature['title'] ?? '' }}
                    </h6>

                    <p>
                        {{ $feature['desc'] ?? '' }}
                    </p>

                </div>
            </div>
        @endforeach
    @endif

</div>

                </div>
            </div>
    </section>

    @include('partially/about-section')

    @include('partially/process-section')

    @include('partially/why-section')

   @include('partially/team-section')

    <div class="modal fade" id="exampleModal" tabindex="-1"style=background-color:black;overflow:hidden;>
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="custom-container"style="overflow-y:scroll !important;">
                        <!-- right image -->
                        <div class="image-wrapper"style=height:650px;>
                        </div>
                        <div class="col-lg-8">
                            <!--custom header -->
                            <div class="modal-header-custom">
                                <h1 class="mb-0" style="font-family: 'Playfair Display', serif;">
                                    📝 LoanApplication
                                </h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="card-body p-5 pt-2">
                              @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                                
                                <form action="{{ route('loan.store') }}" method="POST">
    @csrf

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Full Name *</label>
            <input type="text" 
                   name="full_name" 
                   class="form-control" 
                   placeholder="Enter your full name"
                   required>
        </div>

        <div class="col-md-6">
    <label class="form-label">Phone Number *</label>
    <input type="tel"
           name="phone"
           value="{{ old('phone') }}"
           class="form-control @error('phone') is-invalid @enderror"
           placeholder="+91 9876543210"
           required>

    @error('phone')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


        <div class="col-md-6">
    <label class="form-label">Email *</label>
    <input type="email"
           name="email"
           value="{{ old('email') }}"
           class="form-control @error('email') is-invalid @enderror"
           placeholder="your@email.com"
           required>

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>


        <div class="col-md-6">
            <label class="form-label">DOB *</label>
            <input type="date" 
                   name="dob"
                   class="form-control" 
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label">State *</label>
            <select id="state" 
                    name="state" 
                    class="form-select" 
                    required>
                <option value="">Select State</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">City *</label>
            <select id="city" 
                    name="city"
                    class="form-select" 
                    required>
                <option value="">Select City</option>
            </select>
        </div>

        <div class="col-md-6 pt-3">
            <label class="form-label">Address</label>
            <textarea name="address"
                      class="form-control" 
                      rows="1"></textarea>
        </div>

        <div class="col-md-6 pt-3">
            <label class="form-label">Loan Tenure *</label>
            <input type="text"
                   name="loan_tenure"
                   class="form-control" 
                   placeholder="Tenure in months"
                   required>
        </div>

        <div class="col-md-6 pt-3">
            <label class="form-label">Loan Amount *</label>
            <input type="text"
                   name="loan_amount"
                   class="form-control" 
                   placeholder="10,000/-" 
                   required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Loan Type *</label>
            <select name="loan_type"
                    class="form-select" 
                    required>
                <option value="">Select Type</option>
                <option value="Personal Loan">Personal Loan</option>
                <option value="Home Loan">Home Loan</option>
                <option value="Business Loan">Business Loan</option>
                <option value="Working Capital Limit">Working Capital Limit</option>
                <option value="CC Limit+Team Loan">CC Limit+Team Loan</option>
                <option value="Team Loan">Team Loan</option>
                <option value="Loan Against Property">Loan Against Property</option>
                <option value="Auto Loan">Auto Loan</option>
                <option value="OD/DOD Limit">OD/DOD Limit</option>
                <option value="Balance Transfer">Balance Transfer</option>
            </select>
        </div>

    </div>

    <div class="custom-btn-row mt-4">
        <button type="button" 
                class="btn btn-secondary" 
                data-bs-dismiss="modal">
            Close
        </button>

        <button type="submit" 
                class="btn btn-primary">
            Save changes
        </button>
    </div>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

</form>


                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>      
@endsection
