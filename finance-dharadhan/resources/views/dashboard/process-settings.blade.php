  @include('dashboard/layouts/app')
 <div class="container-scroller">
  @include('dashboard/layouts/header')
          <div class="container-fluid page-body-wrapper" style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')           
      <div class="main-panel">
            <div class="content-wrapper">
                @php
                    $process = json_decode($settings->meta ?? '{}', true);
                @endphp

<div class="container mt-4" style="max-width: 900px;">
    <div class="card shadow-lg border-0 rounded-4">
                  <div class="card-header text-white"
                      style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                      <h5 class="mb-0">🔧 4-Step Process Section</h5>
                  </div>
        <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif
            <form action="{{ route('update.process') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small text-muted">Section Title</label>
                    <input type="text" name="title" class="form-control form-control-sm"
                           value="{{ $process['title'] ?? '' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control form-control-sm"
                           value="{{ $process['subtitle'] ?? '' }}">
                </div>
                <h6 class="fw-bold mb-2">Steps</h6>
                <div id="steps-wrapper">
                    @if(!empty($process['steps']))
                        @foreach($process['steps'] as $index => $step)
                            <div class="card mb-2 p-2 step-item">
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="fw-bold">{{ $index + 1 }}.</span>
                                    <input type="text" name="steps[{{ $index }}][title]"
                                          class="form-control form-control-sm"
                                          value="{{ $step['title'] ?? '' }}"
                                          placeholder="Step Title">
                                    <input type="text" name="steps[{{ $index }}][icon]"
                                          class="form-control form-control-sm"
                                          value="{{ $step['icon'] ?? '' }}"
                                          placeholder="Bootstrap Icon Class (optional)">
                                    <button type="button" class="btn btn-danger btn-sm"
                                            onclick="removeStep(this)">✖</button>
                                </div>
                                <textarea name="steps[{{ $index }}][description]"
                                          class="form-control form-control-sm mt-1"
                                          placeholder="Step Description">{{ $step['description'] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    @endif
                </div>
                <button type="button" class="btn btn-primary btn-sm mt-2" onclick="addStep()">➕ Add Step</button>
                <div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
</div>
            </form>
        </div>
    </div>
</div>

      