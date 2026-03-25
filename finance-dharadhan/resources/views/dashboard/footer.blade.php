@include('dashboard/layouts/app')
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
$footer = json_decode(\App\Models\Setting::where('name','footer_settings')->value('meta'), true);
@endphp

<div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">⚙️ Footer Settings</h4>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('update.footer') }}" method="POST">
            @csrf

            <!-- CONTACT INFO -->
            <div class="mb-4">
                <h5 class="fw-bold text-primary">📞 Contact Info</h5>

                <div class="row">
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control mb-2"
                            value="{{ $footer['email'] ?? '' }}" placeholder="Email Address">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control mb-2"
                            value="{{ $footer['phone'] ?? '' }}" placeholder="Phone Number">
                    </div>
                </div>
            </div>

           <!-- SERVICES -->
<div class="mb-4">
    <h5 class="fw-bold text-primary">📌 Services (Dharadhan)</h5>
    <div id="services-wrapper">
        @foreach($footer['services'] ?? [''] as $item)
            <div class="d-flex mb-2 service-item">
                <input type="text" name="services[]" value="{{ $item }}" class="form-control">
                <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="removeField(this)">✖</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="addField('services','services-wrapper')">
        ➕ Add Service
    </button>
</div>

<!-- COMPANY -->
<div class="mb-4">
    <h5 class="fw-bold text-primary">🏢 Company Links</h5>
    <div id="company-wrapper">
        @foreach($footer['company_links'] ?? [''] as $item)
            <div class="d-flex mb-2 company-item">
                <input type="text" name="company_links[]" value="{{ $item }}" class="form-control">
                <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="removeField(this)">✖</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="addField('company_links','company-wrapper')">
        ➕ Add Company Link
    </button>
</div>

<!-- LEGAL -->
<div class="mb-4">
    <h5 class="fw-bold text-primary">⚖️ Legal Links</h5>
    <div id="legal-wrapper">
        @foreach($footer['legal_links'] ?? [''] as $item)
            <div class="d-flex mb-2 legal-item">
                <input type="text" name="legal_links[]" value="{{ $item }}" class="form-control">
                <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="removeField(this)">✖</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn custom-btn btn-sm  ms-2" onclick="addField('legal_links','legal-wrapper')">
        ➕ Add Legal Link
    </button>
</div>

            <!-- COPYRIGHT -->
            <div class="mb-4">
                <h5 class="fw-bold text-primary">© Copyright</h5>

                <input type="text" name="copyright" class="form-control"
                    value="{{ $footer['copyright'] ?? '' }}" placeholder="© 2026 Dharadhan">
            </div>

<div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Footer</button>
</div>
            </div>

        </form>
    </div>
           