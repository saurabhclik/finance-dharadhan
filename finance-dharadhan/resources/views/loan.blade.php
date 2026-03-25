<form action="{{ route('loan.store') }}" method="POST">
    @csrf

    <input type="text" name="full_name" placeholder="Full Name"><br>
    <input type="text" name="phone" placeholder="Phone"><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="date" name="dob"><br>
    <input type="text" name="state" placeholder="State"><br>
    <input type="text" name="city" placeholder="City"><br>
    <input type="text" name="loan_tenure" placeholder="Loan Tenure"><br>
    <input type="text" name="loan_amount" placeholder="Loan Amount"><br>
    <input type="text" name="loan_type" placeholder="Loan Type"><br>

    <button type="submit">Submit</button>
</form>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif
