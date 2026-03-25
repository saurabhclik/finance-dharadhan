<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Loan Management</title>

<link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">

<link href="{{ asset('assets/css/float-chart.css')}}" rel="stylesheet">
<link href="{{ asset('assets/css/admin-style.css') }}" rel="stylesheet">
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}
.form-row{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.form-group{
    flex:1;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:500;
}

.form-group input,
.form-group select{
    width:100%;
    padding:8px;
    border:1px solid #ccc;
    border-radius:4px;
}

.loan-form-container{
    max-width:900px;
    margin:40px auto;
    background:#ffffff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-left: 350px;
}

.loan-form-container h2{
    margin-bottom:25px;
    font-weight:600;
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
        color: #103b80;

        font-weight: 600;
        font-size: 20px;
        letter-spacing: 0.2px;
        font-family: Playfair Display, serif;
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

.form-row{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.form-group{
    flex:1;
    display:flex;
    flex-direction:column;
}

.form-group label{
    font-weight:500;
    margin-bottom:6px;
}

.form-group input,
.form-group select{
    padding:8px 10px;
    border:1px solid #ccc;
    border-radius:4px;
    font-size:14px;
}

.form-group input:focus,
.form-group select:focus{
    border-color:#1d63d8;
    outline:none;
}

.submit-btn{
    margin-top:20px;
    text-align:center;
}

.submit-btn button{
    background:#28a745;
    color:white;
    border:none;
    padding:10px 25px;
    border-radius:5px;
    cursor:pointer;
}

.submit-btn button:hover{
    background:#218838;
}





body{
background:rgb(255, 255, 255)
}


.loan-table{
width:2800px;
margin:40px auto;
background:#fff;
margin-left:70px;
border-radius:8px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.loan-table th{
background:#f2f4f7;
font-weight:600;
padding:12px;
text-align:left;
}

.loan-table td{
padding:10px;
}

.loan-table td button{
margin-right:5px;
}

/* BUTTONS */

.btn-primary{
background:#1d63d8;
border:none;
padding:6px 12px;
border-radius:4px;
color:#fff;
cursor:pointer;
}

.btn-primary:hover{
background:#174fb0;
}

.btn-danger{
background:#e53935;
border:none;
padding:6px 12px;
border-radius:4px;
color:#fff;
cursor:pointer;
}

.btn-danger:hover{
background:#c62828;
}

/* SIDEBAR HOVER */

.sidebar-nav .sidebar-link:hover {
background-color:#9fbae7 !important;
color:#010508;
}

.sidebar-nav ul .sidebar-item.selected>.sidebar-link {
background:none;
opacity:1;
}
.dataTables_wrapper{
    margin-top: 10px;
    margin-left: 60px; 
}
.btn-primary{
background:#4CAF50;
color:white;
padding:6px 14px;
border:none;
border-radius:4px;
cursor:pointer;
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


</div>
@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif
<div class="loan-form-container">

<h2>Add New Loan</h2>

<form method="POST" action="{{ route('loan.store') }}">
@csrf

<div class="form-row">

<div class="form-group">
<label>Loan Title</label>
<input type="text" name="loan_title" placeholder="Enter Loan Title">
</div>

<div class="form-group">
<label>Bank Name</label>
<input type="text" name="bank_name" placeholder="Enter Bank Name">
</div>

<div class="form-group">
<label>Minimum Amount</label>
<input type="number" name="min_amount" placeholder="Enter Minimum Amount">
</div>

</div>

<div class="form-row">

<div class="form-group">
<label>Maximum Amount</label>
<input type="number" name="max_amount">
</div>

<div class="form-group">
<label>Interest Rate</label>
<input type="number" step="0.01" name="interest_rate">
</div>

<div class="form-group">
<label>Loan Tenure</label>
<input type="number" name="loan_tenure">
</div>

</div>

<div class="form-row">

<div class="form-group">
<label>Processing Fee</label>
<input type="number" name="processing_fee">
</div>

<div class="form-group">
<label>Documents</label>
<select name="documents">
<option>Aadhar Card</option>
<option>PAN Card</option>
<option>Salary Slip</option>
</select>
</div>

<div class="form-group">
<label>Status</label>
<select name="status">
<option>Active</option>
<option>Inactive</option>
</select>
</div>

</div>

<div class="submit-btn">
<button type="submit">Submit</button>
</div>

</form>

</div>




<!-- JS -->
<!-- jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Other Scripts -->
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/waves.js') }}"></script>
<script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('assets/js/dashboard1.js') }}"></script>
<script src="{{ asset('assets/js/app-style-switcher.js') }}"></script>
<script src="{{ asset('assets/js/custom.js') }}"></script>


<script>
$(document).ready(function(){
$('.preloader').hide();

});
$(document).ready(function() {
    $('#loanTable').DataTable();
});
</script>


<script>

$("#addUserLevel").click(function(){

    var level = $("#userLevelName").val();

    $.ajax({
        url: "/add-user-level",
        type: "POST",
        data: {
            level_name: level,
            _token: "{{ csrf_token() }}"
        },

        success:function(response){

            alert("User Level Added Successfully");

            $("#userLevelName").val("");

        }

    });

});

</script>

</body>
</html>





























