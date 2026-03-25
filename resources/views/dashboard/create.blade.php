 @include('dashboard/layouts/app')
 <div class="container-scroller">
  @include('dashboard/layouts/header')
          <div class="container-fluid page-body-wrapper"style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')
         
      <div class="main-panel">
          <div class="content-wrapper">
       <div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-dark text-white"style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
            <h5 class="mb-0">Create Loan</h5></div>
     @if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
     
              <form action="{{ route('loan.store') }}" method="POST" enctype="multipart/form-data">    
                @csrf
                

                <div class="row mx-4 mt-2">

                    <div class="col-md-6 mb-3   ">
                        <label class="form-label">Loan Title</label>
                        <input type="text" name="loan_title" class="form-control"
                               value="{{ old('loan_title') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control"
                               value="{{ old('bank_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Minimum Amount</label>
                        <input type="number" name="min_amount" class="form-control"
                               value="{{ old('min_amount') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Maximum Amount</label>
                        <input type="number" name="max_amount" class="form-control"
                               value="{{ old('max_amount') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Interest Rate (%)</label>
                        <input type="text" name="interest_rate" class="form-control"
                               value="{{ old('interest_rate') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Tenure (Months)</label>
                        <input type="number" name="loan_tenure" class="form-control"
                               value="{{ old('loan_tenure') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Processing Fee</label>
                        <input type="number" name="processing_fee" class="form-control"
                               value="{{ old('processing_fee') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
                            <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Documents Required</label>
                        <textarea name="documents" class="form-control" rows="3">{{ old('documents') }}</textarea>
                    </div>

                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4"style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                        Save Loan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
