 @include('dashboard/layouts/app')
 <div class="container-scroller">
  @include('dashboard/layouts/header')
          <div class="container-fluid page-body-wrapper"style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
  @include('dashboard/layouts/sidebar')
         
      <div class="main-panel">
          <div class="content-wrapper">
              @if(session('success'))
                  <div class="alert alert-success">
                      {{ session('success') }}
                  </div>
              @endif
             <div class="loan-header d-flex justify-content-between align-items-center mb-0">
                <a href="{{ route('loan.create') }}" class="btn add-btn" data-user-level="admin"><i class="fa-solid fa-plus"></i> Add New User Level
                </a>
             </div>
            <div class="container mt-0">
              <div class="loan-container">
                  <div class="table-responsive">
                    <table id="loanTable" class="table custom-table">
                          <thead>
                              <tr>
                                  <th>#</th>
                                  <th>Loan Title</th>
                                  <th>Bank / Company Name</th>
                                  <th>Min Amount</th>
                                  <th>Max Amount</th>
                                  <th>Interest (%)</th>
                                  <th>Tenure</th>
                                  <th>Documents</th>
                                  <th>Status</th>
                                  <th>Action</th>
                              </tr>
                          </thead>
                          <tbody>
                              @foreach($loans as $loan)
                              <tr>
                                  <td>{{ $loan->id }}</td>
                                  <td class="fw-semibold">{{ $loan->loan_title }}</td>
                                  <td>{{ $loan->bank_name }}</td>
                                  <td>₹{{ $loan->min_amount }}</td>
                                  <td>₹{{ $loan->max_amount }}</td>
                                  <td>{{ $loan->interest_rate }}%</td>
                                  <td>{{ $loan->loan_tenure }}</td>
                                  <td>{{ $loan->documents }}</td>

                                  <td>
                                      <span class="badge bg-success">
                                          {{ $loan->status }}
                                      </span>
                                  </td>

                                <td>

                              <a href="{{ route('dashboard.edit', $loan->id) }}" class="icon-btn edit-btn"   title="Edit">
                                  <i class="ti-pencil">✍</i>
                              </a>
                            <form action="{{ route('dashboard.delete', $loan->id) }}" method="POST" class="d-inline delete-form">
    @csrf
    @method('DELETE')

    <button type="submit" class="icon-btn delete-btn" title="Delete">
        <i class="fa-solid fa-trash"></i>
    </button>
</form>


                             
                              @endforeach
                      </tbody>
                    </table>
                  </div>

              </div> 

      </div>

             