
 <div class="container">

<div class="title">
<p>Create</p>
</div>
@if(session('success'))
<div class="alert alert-success" style="margin:20px;">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('loan.store') }}" method="POST">
@csrf

<div class="user_details">

<div class="input_box">
<label>Loan Title</label>
<input type="text" name="loan_title" placeholder="Enter Loan Title">
</div>

<div class="input_box">
<label>Bank / Company Name</label>
<input type="text" name="bank_name" placeholder="Enter Bank Name">
</div>

<div class="input_box">
<label>Minimum Amount</label>
<input type="number" name="min_amount" placeholder="Enter Minimum Amount">
</div>

<div class="input_box">
<label>Maximum Amount</label>
<input type="number" name="max_amount" placeholder="Enter Maximum Amount">
</div>

<div class="input_box">
<label>Interest Rate (%)</label>
<input type="number" name="interest_rate" placeholder="Enter Interest Rate">
</div>

<div class="input_box">
<label>Loan Tenure</label>
<input type="number" name="loan_tenure" placeholder="Enter Tenure">
</div>

<div class="input_box">
<label>Processing Fee</label>
<input type="number" name="processing_fee" placeholder="Enter Fee">
</div>

<div class="input_box">
<label>Required Documents</label>
<input type="text" name="documents" placeholder="Enter Documents">
</div>

<div class="input_box">
<label>Status</label>
<select name="status">
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
</div>

</div>

<div class="reg_btn">
 
<input type="submit" value="Submit">
</div>

</form>

</div>
  

