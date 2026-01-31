<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_loan_guarantor', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('(UUID())'));
            $table->uuid('client_id');
            $table->uuid('loan_id');
            $table->uuid('guarantor_id');
            $table->timestamps();

            $table->unique(['client_id','loan_id','guarantor_id']);

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
            $table->foreign('guarantor_id')->references('id')->on('guarantors')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_loan_guarantor');
    }
};
