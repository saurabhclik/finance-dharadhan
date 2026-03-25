<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Http\Controllers\AdminController;
class LoanController extends Controller
{
public function index()
{
    $loans = Loan::all();
    return view('dashboard.loan', compact('loans'));
}

public function create()
{
    return view('dashboard.create');
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'loan_title' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'min_amount' => 'required|numeric',
            'max_amount' => 'required|numeric',
            'interest_rate' => 'required|numeric',
            'loan_tenure' => 'required|numeric',
            'processing_fee' => 'required|numeric',
            'documents' => 'required|string',
            'status' => 'required'
        ]);

        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {            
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

            return redirect()->back()->with('success','Loan Created Successfully');

        } catch (\Exception $e) {

            return redirect()->back()
                ->with('error','Something went wrong: '.$e->getMessage())
                ->withInput();
        }

    }


        public function edit($id)
{
    $loan = Loan::findOrFail($id);
    return view('dashboard.edit'
, compact('loan'));
}

public function update(Request $request, $id)
{
    $loan = Loan::findOrFail($id);

    $loan->loan_title = $request->loan_title;
    $loan->bank_name = $request->bank_name;
    $loan->min_amount = $request->min_amount;
    $loan->max_amount = $request->max_amount;
    $loan->interest_rate = $request->interest_rate;
    $loan->loan_tenure = $request->loan_tenure;
    $loan->processing_fee = $request->processing_fee;
    $loan->documents = $request->documents;
    $loan->status = $request->status;

    $loan->save();

    return redirect()->route('dashboard.loan')
        ->with('success','Loan Updated Successfully');
}

public function delete($id)
{
    $loan = Loan::findOrFail($id);
    $loan->delete();

    return redirect()->back()->with('success','Loan Deleted Successfully');
}

    

}
