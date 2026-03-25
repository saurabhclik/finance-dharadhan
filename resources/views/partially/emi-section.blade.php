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
                                {{ $emi['note'] ?? '' }}
                            </p>
                        </div>
                        <!-- RIGHT IMAGE -->
                        <div class="col-lg-2 text-center">
                            <img src="{{ asset('images/15.png')}}"class="girl-img">
                            @if(!empty($emi['image']))
                    <img src="{{ asset('uploads/emi/'.$emi['image']) }}" class="girl-img">
                @endif

                        </div>
                    </div>
        </div>
    </section>