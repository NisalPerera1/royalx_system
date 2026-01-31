<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guarantors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->uuid('client_id')->nullable();
            $table->string('guarantor_relationship_to_client')->nullable();
            $table->string('guarantor_title')->nullable();
            $table->string('guarantor_full_name');
            $table->date('guarantor_date_of_birth')->nullable();
            $table->string('guarantor_gender')->nullable();
            $table->string('guarantor_civil_status')->nullable();
            $table->string('guarantor_nationality')->nullable();
            $table->string('guarantor_nic_number')->unique();
            $table->string('guarantor_passport_number')->nullable();
            $table->string('guarantor_nic_front_image')->nullable();
            $table->string('guarantor_nic_back_image')->nullable();
            $table->string('guarantor_id_proof_file')->nullable();
            $table->string('guarantor_salary_slip_file')->nullable();
            $table->string('guarantor_bank_statement_file')->nullable();
            $table->string('guarantor_photo')->nullable();
            $table->text('guarantor_address')->nullable();
            $table->text('guarantor_residential_address')->nullable();
            $table->string('guarantor_contact_number')->nullable();
            $table->string('guarantor_email')->nullable();
            $table->string('guarantor_employment_type')->nullable();
            $table->string('guarantor_profession')->nullable();
            $table->string('guarantor_employer_name')->nullable();
            $table->string('guarantor_employer_address')->nullable();
            $table->string('guarantor_position')->nullable();
            $table->string('guarantor_employment_status')->nullable();
            $table->decimal('guarantor_basic_salary', 12,2)->nullable();
            $table->decimal('guarantor_allowances', 12,2)->nullable();
            $table->decimal('guarantor_other_income_sources', 12,2)->nullable();
            $table->string('guarantor_bank_name')->nullable();
            $table->string('guarantor_branch')->nullable();
            $table->string('guarantor_account_number')->nullable();
            $table->boolean('guarantor_existing_loans')->default(false);
            $table->decimal('guarantor_existing_loan_amount', 12,2)->nullable();
            $table->boolean('guarantor_credit_cards')->default(false);
            $table->decimal('guarantor_monthly_obligations', 12,2)->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantors');
    }
};
