@extends('admin-panel.layouts.app')

@section('content')

<h2>Form Page</h2>

<form>

<div class="mb-3">
<label>Name</label>
<input type="text" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" class="form-control">
</div>

<button class="btn btn-primary">Submit</button>

</form>

@endsection
