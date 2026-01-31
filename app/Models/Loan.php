<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\UUID;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory, UUID;

    protected $keyType = 'string';
    public $incrementing = false;

    const STATUS_DRAFT      = 'DRAFT';
    const STATUS_PENDING    = 'PENDING';
    const STATUS_APPROVED   = 'APPROVED';
    const STATUS_DISBURSED  = 'DISBURSED';
    const STATUS_ACTIVE     = 'ACTIVE';
    const STATUS_COMPLETED  = 'COMPLETED';
    const STATUS_DEFAULTED  = 'DEFAULTED';
    const STATUS_REJECTED   = 'REJECTED';

   protected $fillable = [
    'loan_number',
    'client_id',
    'loan_status',
    'loan_type',
    'loan_amount',
    'interest_rate',
    'repayment_scheme',
    'number_of_installments',
    'installment_amount',
    'liable_amount',
    'outstanding_balance',
    'total_paid',
    'application_date',
    'approval_date',
    'approved_by',
    'disbursement_date',
    'disbursed_by',
    'rejected_by',
    'rejection_reason',
    'due_date',
    'auto_sms',
    'allow_partial_payments',
    'is_rescheduled',
    'rescheduled_date',
    'documents',
    'loan_purpose',
    'grace_period',
    'penalty_rate',
    'penalty_amount',
    'service_fee',
    'insurance_fee',
    'fees_charged',
    'total_repayable',
    'write_off_amount',
    'collateral_type',
    'collateral_value',
    'collateral_description',
    'first_installment_date',
    'last_payment_date',
    'closed_date',
    'is_secured',
    'is_written_off',
    'is_settled'
];


    // Relationships
    public function client() { return $this->belongsTo(Client::class); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
    public function guarantors() { return $this->belongsToMany(Guarantor::class, 'client_loan_guarantor')->withPivot('client_id')->withTimestamps(); }
    public function repayments() { return $this->hasMany(Repayment::class); }
    public function payments()   { return $this->hasMany(LoanPayment::class, 'loan_id', 'id'); }

    // Accessors
    public function getTotalRepayableAttribute() { return $this->installment_amount * $this->number_of_installments; }
    public function getProfitAttribute() { return $this->totalRepayable - $this->loan_amount; }

    protected static function boot()
    {
        parent::boot();
        static::creating(function($loan){
            if(empty($loan->loan_number)){
                $lastLoan = self::orderBy('created_at','desc')->first();
                $nextNumber = $lastLoan ? intval(substr($lastLoan->loan_number,5))+1 : 1;
                $loan->loan_number = 'RXLN-'.str_pad($nextNumber,4,'0',STR_PAD_LEFT);
            }
        });
    }

    // Consecutive missed payments
    public function consecutiveMissedPayments()
    {
        $installments = $this->repayments->sortBy('due_date');
        $missedCount = 0;
        $maxMissed = 0;

        foreach ($installments as $payment) {
            $paid = $payment->amount_paid ?? 0;
            $expected = $payment->expected_amount ?? 0;

            if ($payment->due_date < now() && $paid < $expected) {
                $missedCount++;
            } else {
                $missedCount = 0;
            }

            $maxMissed = max($maxMissed, $missedCount);
        }

        return $maxMissed;
    }

    // Dynamic defaulter attribute
    public function getIsDefaulterAttribute()
    {
        if (in_array($this->loan_status, [self::STATUS_DISBURSED, self::STATUS_ACTIVE])) {

            // 1️⃣ Any overdue repayments
            foreach ($this->repayments as $repayment) {
                if ($repayment->due_date < now() && $repayment->remaining_amount > 0) {
                    return true;
                }
            }

            // 2️⃣ No repayments yet but first due date passed
            if ($this->repayments->count() === 0 && $this->due_date < now()) {
                return true;
            }

            // 3️⃣ Optional: 3+ consecutive missed installments
            if ($this->consecutiveMissedPayments() >= 3) {
                return true;
            }
        }

        return false;
    }
}
