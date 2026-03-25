<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body{
            background:#f4f6f9;
        }

        .profile-card{
            max-width:600px;
            margin:60px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
            height:300px;
        }

        .profile-card h3{
        margin-top: 10px;
            font-weight:600;
            font-size: 40px;
            text-align:center;
        }

        label{
            font-weight:600;
        }
        .form-group{
            margin:50px;
            text-align: center;
            font-size: 20px;
        }

        .btn-primary{
            width:400px;
            text-align: center;
            height:30px;

        }
    </style>

</head>
<body>

<div class="container">

<div class="profile-card">

<h3>Edit Profile</h3>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<form action="{{ route('profile.update', $users->id) }}" method="POST">
@csrf

<div class="form-group">
<label>Name</label>
<input type="text" name="name" value="{{ $users->name }}" class="form-control">
</div>

<div class="form-group mt-3">
<label>Email</label>
<input type="email" name="email" value="{{ $users->email }}" class="form-control">
</div>

<center><button type="submit" class="btn btn-primary mt-4">Update Profile</button></center>

</form>

</div>

</div>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

</body>
</html>