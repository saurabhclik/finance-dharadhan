<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

   <head>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>


</head>

<body>


@include('admin-panel.layouts.header')

<div class="container-fluid">
<div class="row">

@include('admin-panel.layouts.sidebar')

<div class="col-md-10 p-4">

@yield('content')

</div>

</div>
</div>



<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

</body>
</html>
