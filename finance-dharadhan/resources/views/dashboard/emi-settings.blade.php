 
 
      @include('dashboard/layouts/app')
    <div class="container-scroller">
      @include('dashboard/layouts/header')
              <div class="container-fluid page-body-wrapper"style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
      @include('dashboard/layouts/sidebar')       
        <div class="main-panel">
            <div class="content-wrapper">
                @php
                $emi = json_decode($settings->meta ?? '{}', true);
                @endphp

    <div class="container mt-4" style="max-width:900px;">
        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-header text-white"
                style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                <h5 class="mb-0">💰 EMI Section Settings</h5>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success small">{{ session('success') }}</div>
                @endif

                <form action="{{ route('update.emi') }}" method="POST" enctype="multipart/form-data">
                    @csrf
 <h6 class="fw-bold text-primary">Buttons</h6>

<div id="button-wrapper">
    @foreach($emi['buttons'] ?? [''] as $btn)
        <div class="input-group mb-2">
            <input type="text" name="buttons[]" value="{{ $btn }}"
                   class="form-control form-control-sm" placeholder="Button Text">
            <button type="button" class="btn btn-danger btn-sm"
                    onclick="this.closest('.input-group').remove()">➖</button>
        </div>
    @endforeach
</div>

<!-- Add Button above Save -->
<div class="mb-3">
    <button type="button" class="btn btn-success btn-sm" 
            onclick="addEmiButtonField()">➕ Add Button</button>
</div>

                    <h6 class="fw-bold text-primary">Note</h6>
                    <textarea name="note" class="form-control form-control-sm mb-3" rows="3">
                      {{ $emi['note'] ?? '' }}
                    </textarea>
                    <h6 class="fw-bold text-primary">Right Image</h6>
                    <input type="file" name="image" class="form-control form-control-sm">
                    @if(!empty($emi['image']))
                        <img src="{{ asset('uploads/emi/'.$emi['image']) }}" height="60" class="mt-2">
                    @endif
                    <div class="text-end">
                      <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

   