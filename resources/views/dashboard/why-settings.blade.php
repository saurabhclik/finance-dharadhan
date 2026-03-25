  @include('dashboard/layouts/app')
  <div class="container-scroller">
  @include('dashboard/layouts/header')
         <div class="container-fluid page-body-wrapper" 
            style="background-color: #f4f6f9; 
            padding: 0px 0px; 
            min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')    
      <div class="main-panel">
          <div class="content-wrapper">
              @php
                  $why = json_decode($settings->meta ?? '{}', true);
              @endphp
                  <div class="container mt-4" style="max-width: 950px;">
                    <div class="card shadow-lg border-0 rounded-4">
                            <div class="card-header text-white"
                                style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                                <h5 class="mb-0">⭐ Why Choose Section</h5>
                            </div>

                            <div class="card-body">

                                @if(session('success'))
                                    <div class="alert alert-success small">{{ session('success') }}</div>
                                @endif

                                <form action="{{ route('update.why') }}" method="POST">
                                    @csrf

                                    <!-- TITLE -->
                                    <div class="mb-3">
                                        <label class="form-label small">Main Title</label>
                    <input type="text" name="title" class="form-control form-control-sm"
                        value="{{ $why['title'] ?? '' }}">
                </div>

                <!-- SUBTITLE -->
               <div class="mb-4">
    <label class="form-label small">Subtitle</label>
    <textarea name="subtitle" class="form-control form-control-sm" rows="2">{{ $why['subtitle'] ?? '' }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label small">Feature</label>

    <div class="row" id="feature-wrapper">

        @if(!empty($why['features'])) 
            @foreach($why['features'] as $i => $feature)
                <div class="col-md-4">
                    <div class="border p-2 mb-2 rounded">

                        <input type="text" 
                               name="features[{{ $i }}][title]" 
                               value="{{ $feature['title'] ?? '' }}"
                               class="form-control form-control-sm mb-1"
                               placeholder="Title">

                        <input type="text" 
                               name="features[{{ $i }}][icon]" 
                               value="{{ $feature['icon'] ?? '' }}"
                               class="form-control form-control-sm mb-1"
                               placeholder="Icon class (bi bi-star)">

                        <textarea name="features[{{ $i }}][desc]" 
                                  class="form-control form-control-sm"
                                  rows="2"
                                  placeholder="Description">{{ $feature['desc'] ?? '' }}</textarea>

                    </div>
                      <button type="button" class="btn btn-danger btn-sm mt-2 mb-3 remove-feature "style=width:70px;background-color:#4B49AC;color:white;>
    Delete
</button>
                </div>
            @endforeach  


    </div>
    <button type="button" class="btn custom-btn btn-sm  ms-2 mt-3" onclick="addFeature()">
        + Add Feature
    </button>
</div>


                <div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
</div>

            </form>
    @endif 
                           
           
           
  

@section('scripts')
<script>
function addFeature() {
    let html = `
    <div class="border p-2 mb-2 rounded">
        <input type="text" name="features[][title]" class="form-control form-control-sm mb-1" placeholder="Title">
        <input type="text" name="features[][icon]" class="form-control form-control-sm mb-1" placeholder="Icon class (bi bi-star)">
        <textarea name="features[][desc]" class="form-control form-control-sm" rows="2" placeholder="Description"></textarea>
    </div>`;
    
    document.getElementById('feature-wrapper').insertAdjacentHTML('beforeend', html);
}
</script>
@endsection
    <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
    <!-- End custom js for this page-->
  </body>
</html>





























