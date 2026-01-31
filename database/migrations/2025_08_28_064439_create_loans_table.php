<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            // Primary key
            $table->uuid('id')->primary();

            // Loan info
            $table->string('loan_number')->unique();
            $table->uuid('client_id'); // links to clients.id
            $table->enum('loan_status', ['DRAFT','PENDING','APPROVED','DISBURSED','ACTIVE','COMPLETED','DEFAULTED','REJECTED'])->default('DRAFT');
            $table->string('loan_type');
            $table->decimal('loan_amount', 15,2)->default(0);
            $table->decimal('interest_rate', 8,2)->default(0);
            $table->enum('repayment_scheme', ['DAILY','WEEKLY','BIWEEKLY','MONTHLY'])->default('MONTHLY');
            $table->integer('number_of_installments')->default(1);
            $table->decimal('installment_amount', 15,2)->default(0);
            $table->decimal('liable_amount', 15,2)->default(0);
            $table->decimal('outstanding_balance', 15,2)->default(0);
            $table->decimal('total_paid', 15,2)->default(0);

            // Dates
            $table->date('application_date')->nullable();
            $table->date('approval_date')->nullable();
            $table->date('disbursement_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('rescheduled_date')->nullable();
            $table->date('first_installment_date')->nullable();
            $table->date('last_payment_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->date('default_date')->nullable();

            // Flags
            $table->boolean('auto_sms')->default(false);
            $table->boolean('allow_partial_payments')->default(false);
            $table->boolean('is_rescheduled')->default(false);
            $table->boolean('is_secured')->default(false);
            $table->boolean('is_written_off')->default(false);
            $table->boolean('is_settled')->default(false);

            // Fees and penalties
            $table->integer('grace_period')->default(0);
            $table->decimal('penalty_rate', 8,2)->default(0);
            $table->decimal('penalty_amount', 15,2)->default(0);
            $table->decimal('service_fee', 15,2)->default(0);
            $table->decimal('insurance_fee', 15,2)->default(0);
            $table->decimal('fees_charged', 15,2)->default(0);
            $table->decimal('total_repayable', 15,2)->default(0);
            $table->decimal('write_off_amount', 15,2)->default(0);

            // Collateral
            $table->string('collateral_type')->nullable();
            $table->decimal('collateral_value', 15,2)->default(0);
            $table->text('collateral_description')->nullable();

            $table->text('documents')->nullable();
            $table->string('loan_purpose')->nullable();

            // Users involved
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('disbursed_by')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();

            // Timestamps
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('disbursed_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('rejected_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
