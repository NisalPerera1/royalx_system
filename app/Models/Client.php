<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory, UUID;

    protected $fillable = [
        // Basic Info
        'client_name',
        'client_contact',
        'client_address',
        'client_id_proof',
        'client_id_proof_file',
        'client_guarantor',
        'client_referral_code',
        'client_referred_by',
        'client_image',

        // Application & KYC
        'client_application_type',
        'client_relationship_with_bank',
        'client_bank',
        'client_branch',
        'client_account_number',
        'client_title',
        'client_full_name',
        'client_civil_status',
        'client_date_of_birth',
        'client_nationality',
        'client_permanent_address',
        'client_residential_address',

        // Overseas Contact
        'client_overseas_contact_name',
        'client_overseas_contact_relationship',
        'client_overseas_contact_mobile',
        'client_overseas_contact_residence',
        'client_overseas_contact_office',

        // Identification
        'client_email',
        'client_nic_no',
        'client_nic_front_image',
        'client_nic_back_image',
        'client_passport_no',
        'client_residence_visa_available',
        'client_residence_visa_expiry',

        // Employment
        'client_employment_type',
        'client_profession',
        'client_employer_name',
        'client_employer_address',
        'client_present_position',
        'client_employment_status',
        'client_prev_employment_years',
        'client_prev_employment_months',

        // Loan & Financial
        'client_basic_salary',
        'client_fixed_allowances',
        'client_professional_income',
        'client_variable_income',
        'client_income_source',
        'client_existing_loan_repayments',
        'client_credit_cards',
        'client_loan_application',
        'client_salary_credited_to_bank',
        'client_guarantors_available',
    ];

    protected $casts = [
        'client_guarantors' => 'array',
    ];

   public function loans()
{
    return $this->hasMany(Loan::class);
}

public function guaranteedLoans()
{
    return $this->belongsToMany(Loan::class, 'loan_guarantor')
                ->withPivot('guarantor_id')
                ->withTimestamps();
}


    public function referrer()
    {
        return $this->belongsTo(Client::class, 'client_referred_by', 'client_referral_code');
    }

    public function referrals()
    {
        return $this->hasMany(Client::class, 'client_referred_by', 'client_referral_code');
    }

    // OLD single guarantor (keep if still needed)
    public function guarantor()
    {
        return $this->belongsTo(Guarantor::class, 'client_guarantor');
    }

    // NEW many-to-many guarantors
    public function guarantors()
    {
        return $this->belongsToMany(
            Guarantor::class,
            'client_guarantor',
            'client_id',
            'guarantor_id'
        )->withTimestamps();
    }



    public static function cribsClients()
{
    return Client::with('loans.repayments')
        ->get()
        ->filter(function ($client) {
            foreach ($client->loans as $loan) {
                if ($loan->is_defaulter) return true;
            }
            return false;
        });
}



}
