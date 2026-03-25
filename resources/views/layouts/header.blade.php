<nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white" href="#">
    <img 
    src="{{ !empty($site['logo']) 
            ? asset('uploads/logo/'.$site['logo']) 
            : asset('images/logo.png') }}" 
    height="130px">


            </a>
            <button class="navbar-toggler bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navmenu">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown position-static">
                        <a class="nav-link dropdown-toggle" href="#" id="loansDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Loans
                        </a>

                        <div class="dropdown-menu w-100 mt-0 border-0 shadow p-4"style=border-radius:30px;>
                            <div class="container">
                                <div class="row">

                                    <!-- Left Sidebar -->
                                    <div class="col-md-3 border-end">
                                        <div class="list-group">
                                            <a href="#" class="list-group-item list-group-item-action active">
                                                Personal Loan
                                            </a>
                                            <a href="#" class="list-group-item list-group-item-action">
                                                Business Loan
                                            </a>
                                            <a href="#" class="list-group-item list-group-item-action">
                                                Home Loan
                                            </a>
                                            <a href="#" class="list-group-item list-group-item-action">
                                                Other Loans
                                            </a>
                                        </div>
                                    </div>

                                        <!-- Overview -->
                                        <div class="col-md-3">
                                            <h6 class="fw-bold">Overview</h6>
                                            @foreach($site['loans_overview'] ?? [] as $item)
                                                <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                                                    {{ $item['title'] ?? '' }}
                                                </a>
                                            @endforeach
                                        </div>

                                        <!-- By Amount -->
                                        <div class="col-md-3">
                                            <h6 class="fw-bold">By Amount</h6>
                                        @foreach($site['loans_amount'] ?? [] as $item)
                                            @if(!empty($item['title']))
                                                <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                                                    {{ $item['title'] }}
                                                </a>
                                            @endif
                                        @endforeach



                                        </div>

                                        <!-- By Type -->
                                        <div class="col-md-3">
                                            <h6 class="fw-bold">By Type</h6>
                                    @foreach($site['loans_type'] ?? [] as $item)
                                        @if(!empty($item['title']))
                                            <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                                                {{ $item['title'] }}
                                            </a>
                                        @endif
                                    @endforeach


                                        </div>

                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item dropdown position-static">
                            <a class="nav-link dropdown-toggle" href="#" id="creditDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Credit Cards
                            </a>

                            <div class="dropdown-menu " style=border-radius:30px;width:1000px;margin-left:15%;>
                                <div class="container">
                                    <div class="row">


                                        <!-- Column 1 -->
                                        <div class="col-md-4 border-end">
                                            <h5 class="mega-heading">Overview</h5>
                                                @foreach($site['credit_overview'] ?? [] as $item)
                                                    @if(!empty($item['title']))
                                                        <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                                                            {{ $item['title'] }}
                                                        </a>
                                                    @endif
                                                @endforeach



                                        </div>

                                        <!-- Column 2 -->
                                        <div class="col-md-4 border-end">
                                            <h5 class="mega-heading">By Category</h5>
                                            @foreach($site['credit_category'] ?? [] as $item)
                                                @if(!empty($item['title']))
                                                    <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                                                        {{ $item['title'] }}
                                                    </a>
                                                @endif
                                            @endforeach



                                        </div>

                                        <!-- Column 3 -->
                                        <div class="col-md-4">
                                            <h5 class="mega-heading invisible">Hidden</h5>
    @foreach($site['credit_extra'] ?? [] as $item)
        @if(!empty($item['title']))
            <a href="{{ $item['url'] ?? '#' }}" class="mega-link">
                {{ $item['title'] }}
            </a>
        @endif
    @endforeach



                                        </div>

                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Credit Score</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Calculators</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Learn & Resources</a>
                        </li>
                        <li class="nav-item ms-3">
                            <a href="#" class="sign-btn">Sign In</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>