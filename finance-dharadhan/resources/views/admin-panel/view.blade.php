<form action="{{ route('update.logo') }}" method="POST" enctype="multipart/form-data">
@csrf

<label>Upload Logo</label>
<input type="file" name="logo" class="form-control">

<br>

<button type="submit" class="btn btn-primary">Update Logo</button>

</form>
