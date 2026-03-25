<form action="{{ route('loan.delete',$loan->id) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Delete</button>
</form>
