@include('dashboard/layouts/app')

<div class="container-scroller">
    @include('dashboard/layouts/header')
    
    <div class="container-fluid page-body-wrapper" style="background-color: #f4f6f9; padding:0; min-height:100vh;">
        @include('dashboard/layouts/sidebar')

        <div class="main-panel p-4">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @php
                $site = json_decode($settings->meta ?? '{}', true);

                $loansSidebar   = $site['loans_sidebar'] ?? [];
                $loansOverview  = $site['loans_overview'] ?? [];
                $loansAmount    = $site['loans_amount'] ?? [];
                $loansType      = $site['loans_type'] ?? [];

                $creditOverview = $site['credit_overview'] ?? [];
                $creditCategory = $site['credit_category'] ?? [];
                $creditExtra    = $site['credit_extra'] ?? [];
            @endphp

            <form action="{{ route('update.site') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Single Unified Site Settings Card --}}
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">Site Settings</div>
                    <div class="card-body">

                        {{-- General Settings --}}
                        <h5 class="mb-3 fw-bold">General Settings</h5>

                        {{-- Logo --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Logo</label>
                            <div class="mb-2">
                                <img src="{{ !empty($site['logo']) ? asset('uploads/logo/'.$site['logo']) : asset('images/logo.png') }}" 
                                     class="img-thumbnail" style="max-height:100px;">
                            </div>
                            <input type="file" name="logo" class="form-control">
                            
                        </div>

                        {{-- Heading & Description --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Heading</label>
                            <input type="text" name="heading" class="form-control" value="{{ $site['heading'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ $site['description'] ?? '' }}</textarea>
                        </div>

                        {{-- Buttons --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button 1 Text</label>
                                <input type="text" name="button1_text" class="form-control" value="{{ $site['button1_text'] ?? 'Get Started Today' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button 1 URL</label>
                                <input type="text" name="button1_url" class="form-control" value="{{ $site['button1_url'] ?? '#' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button 2 Text</label>
                                <input type="text" name="button2_text" class="form-control" value="{{ $site['button2_text'] ?? 'Calculate EMI' }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button 2 URL</label>
                                <input type="text" name="button2_url" class="form-control" value="{{ $site['button2_url'] ?? '#' }}">
                            </div>
                        </div>

                        {{-- Hero Image --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Hero Image</label>
                            <input type="file" name="hero_image" class="form-control">
                        </div>

                        {{-- Menu Sections --}}
                        @php
                            $menuSections = [
                                'Loans Menu' => [
                                    'sections' => [
                                        'loans_sidebar' => $loansSidebar,
                                        'loans_overview' => $loansOverview,
                                        'loans_amount' => $loansAmount,
                                        'loans_type' => $loansType
                                    ]
                                ],
                                'Credit Card Menu' => [
                                    'sections' => [
                                        'credit_overview' => $creditOverview,
                                        'credit_category' => $creditCategory,
                                        'credit_extra' => $creditExtra
                                    ]
                                ]
                            ];
                        @endphp

                        @foreach($menuSections as $title => $menu)
    <h5 class="mt-4 mb-3 fw-bold">{{ $title }}</h5>
    @foreach($menu['sections'] as $key => $items)
        <div class="mb-3">
            <label class="form-label fw-bold">{{ ucwords(str_replace('_',' ',$key)) }}</label>
            <div id="{{ $key }}_wrapper">
                @forelse($items as $item)
                    <div class="row mb-2 align-items-center menu-item-row">
                        <div class="col-md-5">
                            <input type="text" name="{{ $key }}[title][]" class="form-control" value="{{ $item['title'] }}" placeholder="Title">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="{{ $key }}[url][]" class="form-control" value="{{ $item['url'] }}" placeholder="URL">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="button" class="btn  btn-sm px-4" 
                                    onclick="addMenuField('{{ $key }}_wrapper','{{ $key }}')">➕ </button>
                            <button type="button" class="btn  btn-sm px-1" 
                                    onclick="deleteMenuField(this)">➖</button>
                        </div>
                    </div>
                @empty
                    <div class="row mb-2 align-items-center menu-item-row">
                        <div class="col-md-5">
                            <input type="text" name="{{ $key }}[title][]" class="form-control" placeholder="Title">
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="{{ $key }}[url][]" class="form-control" placeholder="URL">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="button" class="btn  btn-sm px-4" 
                                    onclick="addMenuField('{{ $key }}_wrapper','{{ $key }}')">➕ </button>
                            <button type="button" class="btn  btn-sm px-1" 
                                    onclick="deleteMenuField(this)">➖</button>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach
@endforeach


                        {{-- Save Button --}}
                        <div class="text-end">
                      <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
                    </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

