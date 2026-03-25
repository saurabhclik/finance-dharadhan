<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{

    protected $table = 'loans';

    protected $fillable = [
        'loan_title',
        'bank_name',
        'min_amount',
        'max_amount',
        'interest_rate',
        'loan_tenure',
        'processing_fee',
        'documents',
        'status'
    ];

}
