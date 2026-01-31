<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->uuid('id')->primary(); // UUID primary key

            // Basic Info
            $table->string('client_name');
            $table->string('client_contact');
            $table->string('client_id_proof')->nullable();
            $table->string('client_id_proof_file')->nullable();
            $table->json('client_guarantors')->nullable();
            $table->string('client_referral_code')->unique()->nullable();
            $table->string('client_application_type')->nullable();
            $table->string('client_relationship_with_bank')->nullable();
            $table->string('client_bank')->nullable();
            $table->string('client_branch')->nullable();
            $table->string('client_account_number')->nullable();
            $table->string('client_title')->nullable();
            $table->string('client_full_name')->nullable();
            $table->string('client_civil_status')->nullable();
            $table->date('client_date_of_birth')->nullable();
            $table->string('client_nationality')->nullable();
            $table->text('client_permanent_address')->nullable();
            $table->text('client_residential_address')->nullable();

            // Overseas Contact
            $table->string('client_overseas_contact_name')->nullable();
            $table->string('client_overseas_contact_relationship')->nullable();
            $table->string('client_overseas_contact_mobile')->nullable();
            $table->string('client_overseas_contact_residence')->nullable();
            $table->string('client_overseas_contact_office')->nullable();

            // Identification
            $table->string('client_email')->nullable();
            $table->string('client_nic_no')->nullable();
            $table->string('client_nic_front_image')->nullable();
            $table->string('client_nic_back_image')->nullable();
            $table->string('client_passport_no')->nullable();
            $table->string('client_loan_application')->nullable();
            $table->boolean('client_residence_visa_available')->nullable();
            $table->date('client_residence_visa_expiry')->nullable();
            $table->string('client_image')->nullable();

            // Employment
            $table->string('client_employment_type')->nullable();
            $table->string('client_profession')->nullable();
            $table->string('client_employer_name')->nullable();
            $table->text('client_employer_address')->nullable();
            $table->string('client_present_position')->nullable();
            $table->string('client_employment_status')->nullable();
            $table->integer('client_prev_employment_years')->nullable();
            $table->integer('client_prev_employment_months')->nullable();

            // Financial
            $table->decimal('client_basic_salary', 15,2)->nullable();
            $table->decimal('client_fixed_allowances', 15,2)->nullable();
            $table->decimal('client_professional_income', 15,2)->nullable();
            $table->decimal('client_variable_income', 15,2)->nullable();
            $table->string('client_income_source')->nullable();
            $table->text('client_existing_loan_repayments')->nullable();
            $table->text('client_credit_cards')->nullable();
            $table->boolean('client_salary_credited_to_bank')->nullable();
            $table->boolean('client_guarantors_available')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
