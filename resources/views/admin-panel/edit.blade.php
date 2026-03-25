<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Loan</title>

<link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">

<link href="{{ asset('assets/css/float-chart.css')}}" rel="stylesheet">
<link href="{{ asset('assets/css/admin-style.css') }}" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f4f6f9;
}

    .input-wrapper input:focus {
        border-color: #2c2ccc;
        box-shadow: 0 0 0 0.2rem rgba(44, 44, 204, 0.15);
        outline: none;
    }



    input,
    select,
    .form-control,
    .form-select {
        border: none !important;
        border-bottom: 2px solid #ced4da !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }

    input:focus,
    select:focus,
    .form-control:focus,
    .form-select:focus {
        outline: none !important;
        box-shadow: none !important;
        background-color: #ccdbf1;
        border-bottom: 2px solid #0d6efd !important;
        /* Blue focus line */
    }

    .form-group {
        margin-bottom: 28px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: #1e293b;

        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.2px;
        font-family: Playfair Display, serif;
        font-size: 20px;
    }

    .required {
        color: #ef4444;
        margin-left: 2px;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #ffffff;
        color: #1e293b;
        font-family: Playfair Display, serif;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    input::placeholder,
    textarea::placeholder {
        color: #94a3b8;
    }

    textarea {
        resize: vertical;

        width: 300px;
        font-family: Playfair Display, serif;
    }

    .time-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }


.loan-form{
max-width:900px;
margin:40px auto;
background:#fff;
padding:30px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* TITLE */

.page-title{
font-size:22px;
font-weight:600;
margin-bottom:20px;
}

/* INPUT */

.form-control{
height:42px;
border-radius:5px;
border:1px solid #ddd;
}

.form-control:focus{
border-color:#1d63d8;
box-shadow:none;
}

/* LABEL */

label{
font-weight:500;
margin-bottom:6px;
}

/* BUTTONS */

.btn-success{
background:#28a745;
border:none;
padding:8px 16px;
border-radius:5px;
color:#fff;
}

.btn-success:hover{
background:#218838;
}

.btn-secondary{
background:#6c757d;
border:none;
padding:8px 16px;
border-radius:5px;
color:#fff;
text-decoration:none;
}

.btn-secondary:hover{
background:#5a6268;
}

/* SIDEBAR HOVER */

.sidebar-nav .sidebar-link:hover{
background-color:#9fbae7 !important;
color:#010508;
}

.sidebar-nav ul .sidebar-item.selected>.sidebar-link{
background:none;
opacity:1;
}

</style>

</head>

<body>

<div class="preloader">
<div class="lds-ripple">
<div class="lds-pos"></div>
<div class="lds-pos"></div>
</div>
</div>

@include('admin-panel.layouts.header')
@include('admin-panel.layouts.sidebar')

<div class="loan-form"style=margin-left:350px;>

<div class="page-title">Edit Loan</div>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<form action="{{ route('loan.update',$loan->id) }}" method="POST">

@csrf
@method('PUT')

<div class="row">

<div class="col-md-4 mb-3">
<label>Loan Title</label>
<input type="text" name="loan_title" class="form-control" value="{{ $loan->loan_title }}">
</div>

<div class="col-md-4 mb-3">
<label>Bank / Company Name</label>
<input type="text" name="bank_name" class="form-control" value="{{ $loan->bank_name }}">
</div>

<div class="col-md-4 mb-3">
<label>Minimum Amount</label>
<input type="number" name="min_amount" class="form-control" value="{{ $loan->min_amount }}">
</div>

<div class="col-md-4 mb-3">
<label>Maximum Amount</label>
<input type="number" name="max_amount" class="form-control" value="{{ $loan->max_amount }}">
</div>

<div class="col-md-4 mb-3">
<label>Interest Rate (%)</label>
<input type="text" name="interest_rate" class="form-control" value="{{ $loan->interest_rate }}">
</div>

<div class="col-md-4 mb-3">
<label>Loan Tenure</label>
<input type="text" name="loan_tenure" class="form-control" value="{{ $loan->loan_tenure }}">
</div>

<div class="col-md-4 mb-3">
<label>Processing Fee</label>
<input type="text" name="processing_fee" class="form-control" value="{{ $loan->processing_fee }}">
</div>

<div class="col-md-4 mb-3">
<label>Required Documents</label>
<input type="text" name="documents" class="form-control" value="{{ $loan->documents }}">
</div>

<div class="col-md-4 mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="Active" {{ $loan->status == 'Active' ? 'selected' : '' }}>Active</option>

<option value="Inactive" {{ $loan->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>

</select>

</div>

</div>

<div style="margin-top:20px;">

<button type="submit" class="btn btn-success">Update Loan</button>

<a href="{{ route('admin.loan') }}" class="btn btn-secondary">Back</a>

</div>

</form>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function(){
$('.preloader').hide();
});
</script>

</body>
</html>
