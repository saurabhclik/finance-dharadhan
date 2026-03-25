


 
 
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

                
    <form action="{{ route('dashboard.update', $loan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">

        <!-- Loan Title -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Loan Title</label>
            <input type="text" name="loan_title" class="form-control"
                   value="{{ $loan->loan_title }}" placeholder="Enter loan title">
        </div>

        <!-- Bank Name -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Bank Name</label>
            <input type="text" name="bank_name" class="form-control"
                   value="{{ $loan->bank_name }}" placeholder="Enter bank name">
        </div>

        <!-- Min Amount -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Minimum Amount</label>
            <input type="number" name="min_amount" class="form-control"
                   value="{{ $loan->min_amount }}">
        </div>

        <!-- Max Amount -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Maximum Amount</label>
            <input type="number" name="max_amount" class="form-control"
                   value="{{ $loan->max_amount }}">
        </div>

        <!-- Interest Rate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Interest Rate (%)</label>
            <input type="number" step="0.01" name="interest_rate" class="form-control"
                   value="{{ $loan->interest_rate }}">
        </div>

        <!-- Loan Tenure -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Loan Tenure (Months)</label>
            <input type="number" name="loan_tenure" class="form-control"
                   value="{{ $loan->loan_tenure }}">
        </div>

        <!-- Processing Fee -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Processing Fee</label>
            <input type="number" step="0.01" name="processing_fee" class="form-control"
                   value="{{ $loan->processing_fee }}">
        </div>

        <!-- Documents -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Required Documents</label>
            <input type="text" name="documents" class="form-control"
                   value="{{ $loan->documents }}" placeholder="e.g. Aadhaar, PAN">
        </div>

        <!-- Status -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" {{ $loan->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $loan->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('dashboard.loan') }}" class="btn btn-secondary">
            ← Back
        </a>

        <button type="submit" class="btn btn-primary px-4"style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
            💾 Update Loan
        </button>
    </div>

</form>


</div>

            </div>
        </div>
    </div>

   

