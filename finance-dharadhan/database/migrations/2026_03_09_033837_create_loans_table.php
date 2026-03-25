<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('loans', function (Blueprint $table) {
    $table->id();
    $table->string('loan_title');
    $table->string('bank_name');
    $table->decimal('min_amount',10,2);
    $table->decimal('max_amount',10,2);
    $table->decimal('interest_rate',5,2);
    $table->integer('loan_tenure');
    $table->decimal('processing_fee',10,2);
    $table->string('documents');
    $table->string('status');
    $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }





    
};
