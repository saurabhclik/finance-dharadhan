 @include('dashboard/layouts/app')

    <div class="container-scroller">
  @include('dashboard/layouts/header')
          <div class="container-fluid page-body-wrapper" 
     style="background-color: #f4f6f9; 
            padding: 0px 0px; 
            min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')    
        <!-- partial -->

        
<div class="main-panel">
<div class="content-wrapper">

  
@php
$hero = json_decode(\App\Models\Setting::where('name','hero_section')->value('meta'), true);
@endphp

<div class="container mt-4" style="max-width: 850px;">

    <div class="card hero-card border-0">

        <!-- HEADER -->
        <div class="card-header hero-header d-flex justify-content-between align-items-center bg-primary text-white"">
            <h6 class="mb-0">
                <i class="ti-layout me-2"></i>🚀 Hero Section Settings
            </h6>
        </div>

        <!-- BODY -->
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success py-2 px-3 small">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('update.hero') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- IMAGE SECTION -->
                <div class="row g-3 mb-4">

                    <!-- LEFT -->
                    <div class="col-md-6">
                        <label class="form-label">Left Image</label>

                        <div class="image-box">
                            <input type="file" name="left_image" class="form-control form-control-sm">

                            @if(!empty($hero['left_image']))
                                <img src="{{ asset('uploads/hero/'.$hero['left_image']) }}"style=height:50px;width:50px; class="preview-img">
                            @endif
                        </div>
                    </div>

                    <!-- RIGHT -->
                   <div class="col-md-6">
    <label class="form-label">Right Image</label>
    <div class="image-box">
        <input type="file" name="right_image" class="form-control form-control-sm">

        @if(!empty($hero['right_image']))
            <img src="{{ asset('uploads/hero/'.$hero['right_image']) }}" style="height:50px; width:50px;" class="preview-img" alt="Right Image">
        @endif
    </div>
</div>


                <!-- TEXT CONTENT -->
                <div class="mb-3">
                    <label class="form-label">Top Tagline</label>
                    <input type="text" name="top_text"
                           class="form-control form-control-sm"
                           value="{{ $hero['top_text'] ?? '' }}"
                           placeholder="Short tagline above heading">
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Heading</label>
                    <textarea name="heading"
                              class="form-control form-control-sm"
                              rows="2"
                              placeholder="Main hero title">{{ $hero['heading'] ?? '' }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control form-control-sm"
                              rows="3"
                              placeholder="Brief description">{{ $hero['description'] ?? '' }}</textarea>
                </div>

                <!-- ACTION -->
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Changes will reflect on homepage instantly</small>

                     <div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
</div>
                </div>

            </form>
        </div>
    </div>
</div>

  
           