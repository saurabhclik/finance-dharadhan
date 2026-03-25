{{--      
     
     @include('dashboard/layouts/app')
              <div class="container-scroller">
                @include('dashboard/layouts/header')
                        <div class="container-fluid page-body-wrapper"style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
                @include('dashboard/layouts/sidebar')       
                  <div class="main-panel">
                      <div class="content-wrapper">
                          @php
                          $finance = json_decode($settings->meta ?? '{}', true);
                          @endphp

                        <div class="container mt-4" style="max-width: 900px;">
                            <div class="card shadow-lg border-0 rounded-4">
                                <div class="card-header text-white"
                                    style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                                    <h5 class="mb-0">📝 Why Choose Dharadhan Ventures Section </h5>
                                </div>

                                <div class="card-body p-4">
                                    @if(session('success'))
                                        <div class="alert alert-success small">{{ session('success') }}</div>
                                    @endif

                                    <form action="{{ route('update.finance') }}" method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Heading</label>
                                            <input type="text" name="heading" 
                                            class="form-control form-control-sm"
                                            value="{{ old('heading', $finance['heading'] ?? '') }}">

                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Description</label>
                                            <textarea name="description" class="form-control form-control-sm" rows="3">{{ $finance['description'] ?? '' }}</textarea>
                                        </div>

                                        <h6 class="fw-bold mb-2">Statistics Boxes</h6>
                                        <div id="stats-wrapper">
                                            @if(!empty($finance['stats']))
                                                @foreach($finance['stats'] as $index => $stat)
                                                    <div class="d-flex mb-2 gap-2 align-items-center stat-item">
                                                        <input type="text" name="stats[{{ $index }}][number]" class="form-control form-control-sm"
                                                              value="{{ $stat['number'] }}" placeholder="Number">
                                                        <input type="text" name="stats[{{ $index }}][text]" class="form-control form-control-sm"
                                                              value="{{ $stat['text'] }}" placeholder="Text">
                                                        <button type="button" class="btn btn-danger btn-sm" onclick="removeStat(this)">✖</button>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>

                                        <button type="button" class="btn btn-sm btn-outline-primary mb-3" onclick="addStat()">➕ Add Stat</button>

                                      <div class="text-end">
                                        <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
                                      </div>
                                  </form>
                      </div>
                  </div>
              </div>
 --}}



 @include('dashboard.layouts.app')

<div class="container-scroller">
@include('dashboard.layouts.header')

<div class="container-fluid page-body-wrapper" style="background-color:#f4f6f9; min-height:100vh;">
@include('dashboard.layouts.sidebar')

<div class="main-panel">
<div class="content-wrapper">

@php
    $meta = json_decode($finance->meta ?? '{}', true);
@endphp

<div class="container mt-4" style="max-width:900px;">
    <div class="card shadow-lg border-0 rounded-4">

        <!-- Header -->
        <div class="card-header text-white"
            style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
            <h5 class="mb-0">💰 Finance Section Settings</h5>
        </div>

        <!-- Body -->
        <div class="card-body p-4">

            <!-- Success -->
            @if(session('success'))
                <div class="alert alert-success small">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Errors -->
            @if ($errors->any())
                <div class="alert alert-danger small">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('update.finance') }}" method="POST">
                @csrf

                <!-- Heading -->
                <div class="mb-3">
                    <label class="form-label">Heading</label>
                    <input type="text" name="heading"
                        class="form-control"
                        value="{{ old('heading', $meta['heading'] ?? '') }}">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $meta['description'] ?? '') }}</textarea>
                </div>

                <!-- Stats -->
               <h6 class="fw-bold mb-2">Statistics Boxes</h6>

<div id="stats-wrapper">
    @if(!empty($meta['stats']))
        @foreach($meta['stats'] as $index => $stat)
            <div class="d-flex mb-2 gap-2 align-items-center stat-item">
                
                <input type="text"
                       name="stats[{{ $index }}][number]"
                       class="form-control form-control-sm"
                       value="{{ $stat['number'] ?? '' }}"
                       placeholder="Number">

                <input type="text"
                       name="stats[{{ $index }}][text]"
                       class="form-control form-control-sm"
                       value="{{ $stat['text'] ?? '' }}"
                       placeholder="Text">

                <button type="button"
                        class="btn btn-danger btn-sm"
                        onclick="removeStat(this)">✖</button>
            </div>
        @endforeach
    @endif



                </div>

                <!-- Add Button -->
                <button type="button" onclick="addStat()" class="btn custom-btn btn-sm px-4">
                    ➕ Add Stat
                </button>

                <!-- Submit -->
                <div class="text-end">
                    <button type="submit" class="btn custom-btn btn-sm px-4">
                        💾 Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</div>
</div>
</div>
</div>
