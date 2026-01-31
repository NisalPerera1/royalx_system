<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repayments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('loan_id');
            $table->integer('installment_no')->nullable();
            $table->date('due_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->decimal('amount_due', 15,2)->default(0);
            $table->decimal('amount_paid', 15,2)->default(0);
            $table->decimal('penalty_amount', 15,2)->default(0);
            $table->enum('status', ['pending','paid','missed'])->default('pending');
            $table->enum('payment_method', ['CASH','CHEQUE','BANK_TRANSFER'])->nullable();
            $table->string('reference_number')->nullable();
            $table->boolean('is_late')->default(false);
            $table->boolean('crib_flagged')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repayments');
    }
};
