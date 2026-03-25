<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

</head>

<body class="container">

<h2 class="mt-5">Register</h2>

<form method="POST">
@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control">
</div>

<button class="btn btn-success">Register</button>

</form>

</body>
</html>
