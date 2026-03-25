 @include('dashboard/layouts/app')
  <div class="container-scroller">
  @include('dashboard/layouts/header')
          <div class="container-fluid page-body-wrapper" style="background-color: #f4f6f9;padding: 0px 0px;min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')          
      <div class="main-panel">
          <div class="content-wrapper"> 
              @php
              $about = json_decode($settings->meta ?? '{}', true);
              @endphp

            <div class="container mt-4" style="max-width: 900px;">
                <div class="card shadow-lg border-0 rounded-4">

                    <div class="card-header text-white"
                        style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                        <h5 class="mb-0">📄 About Section</h5>
                    </div>

                      <div class="card-body p-4">
                                    @if(session('success'))
                                        <div class="alert alert-success small">{{ session('success') }}</div>
                                    @endif

                                  <form action="{{ route('update.about') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                      <div class="mb-3">  
                                          <label class="form-label small text-muted">Top Subtitle</label>
                                          <input type="text" name="subtitle" class="form-control form-control-sm"
                                                value="{{ $about['subtitle'] ?? '' }}" placeholder="YOUR TRUSTED PARTNER...">
                                      </div>
                                      <div class="mb-3">
                                          <label class="form-label small text-muted">Main Title</label>
                                          <input type="text" name="title" class="form-control form-control-sm"
                                                value="{{ $about['title'] ?? '' }}" placeholder="About Dharadhan Finance">
                                      </div>
                                      <div class="mb-3">
                                          <label class="form-label small text-muted">Description</label>
                                          <textarea name="description" class="form-control form-control-sm" rows="4"
                                                    placeholder="Enter description">{{ $about['description'] ?? '' }}</textarea>
                                      </div>
                                      <div class="mb-3">
                                          <label class="form-label small text-muted">Right Image</label>
                                          <input type="file" name="image" class="form-control form-control-sm">

                                          @if(!empty($about['image']))
                                              <div class="mt-2">
                                                  <img src="{{ asset('uploads/about/'.$about['image']) }}" 
                                                      class="img-thumbnail" style="height:80px;">
                                              </div>
                                          @endif
                                      </div>
                                      <div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
</div>
                                  </form>

                      </div>
                </div>
            </div>
          