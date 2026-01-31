<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UUID;

class Guarantor extends Model
{
    use HasFactory, UUID;

    protected $fillable = [

        'client_id',
        'guarantor_relationship_to_client',
        'guarantor_title',
        'guarantor_full_name',
        'guarantor_date_of_birth',
        'guarantor_gender',
        'guarantor_civil_status',
        'guarantor_nationality',
        'guarantor_nic_number',
        'guarantor_passport_number',
        'guarantor_nic_front_image',
        'guarantor_nic_back_image',
        'guarantor_id_proof_file',
        'guarantor_salary_slip_file',
        'guarantor_bank_statement_file',
        'guarantor_photo',
        'guarantor_address',
        'guarantor_residential_address',
        'guarantor_contact_number',
        'guarantor_email',
        'guarantor_employment_type',
        'guarantor_profession',
        'guarantor_employer_name',
        'guarantor_employer_address',
        'guarantor_position',
        'guarantor_employment_status',
        'guarantor_basic_salary',
        'guarantor_allowances',
        'guarantor_other_income_sources',
        'guarantor_bank_name',
        'guarantor_branch',
        'guarantor_account_number',
        'guarantor_existing_loans',
        'guarantor_existing_loan_amount',
        'guarantor_credit_cards',
        'guarantor_monthly_obligations',
    ];

    // Single reference (who registered this guarantor)
    public function registeredClient()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // OLD: has many clients via single foreign key (keep if used elsewhere)
    public function guaranteedClients()
    {
        return $this->hasMany(Client::class, 'guarantor_id');
    }

    // NEW many-to-many clients
    public function clients()
    {
        return $this->belongsToMany(
            Client::class,
            'client_guarantor',
            'guarantor_id',
            'client_id'
        )->withTimestamps();
    }

    public function loans()
{
    return $this->belongsToMany(Loan::class, 'loan_guarantor')
                ->withPivot('client_id')
                ->withTimestamps();
}

}
