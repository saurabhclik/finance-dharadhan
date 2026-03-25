<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    protected $table = 'loan_applications';

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'dob',
        'state',
        'city',
        'loan_tenure',
        'loan_amount',
        'loan_type'
    ];
}
