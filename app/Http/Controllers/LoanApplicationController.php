<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use App\Models\LoanApplication;
use App\Models\Loan;

class LoanApplicationController extends Controller
{
    public function form_submit_loan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'   => 'required|string|max:255',
            'phone'       => 'required|string|max:15',
            'email'       => 'required|email',
            'dob'         => 'required|date',
            'state'       => 'required|string',
            'city'        => 'required|string',
            'loan_tenure' => 'required|string',
            'loan_amount' => 'required|string',
            'loan_type'   => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        LoanApplication::create($request->only([
            'full_name',
            'phone',
            'email',
            'dob',
            'state',
            'city',
            'loan_tenure',
            'loan_amount',
            'loan_type'
        ]));

        return redirect()->back()->with('success', 'Application Submitted Successfully!');
    }

    
public function login()
{

return view('auth.login');

}


public function loginPost(Request $request)
{

$request->validate([

'email'=>'required|email',
'password'=>'required'

]);


if(Auth::attempt($request->only('email','password')))
{

return redirect('/dashboard');

}

return back()->withErrors([

'email'=>'Invalid Email or Password'

]);

}

public function index()
{
    $loans = Loan::all();
    return view('dashboard.create', compact('loans')); }

 public function create()
    {
         $loans = Loan::all(); 
        return view('dashboard.loan', compact('loans'));
    }

    public function store(Request $request)
    {
        $loans = new Loan();

        $loans->loan_title = $request->loan_title;
        $loans->bank_name = $request->bank_name;
        $loans->min_amount = $request->min_amount;
        $loans->max_amount = $request->max_amount;
        $loans->interest_rate = $request->interest_rate;
        $loans->loan_tenure = $request->loan_tenure;
        $loans->processing_fee = $request->processing_fee;
        $loans->documents = $request->documents;
        $loans->status = $request->status;

        $loans->save();
        return view('index', compact('loans'));
     
    }

public function update(Request $request, $id)
{
    $loan = LoanApplication::find($id);

    $loan->loan_title = $request->loan_title;
    $loan->save();

    return redirect()->back()->with('success','Loan Updated Successfully');
}


}
