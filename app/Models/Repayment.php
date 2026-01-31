<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Repayment extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id','loan_id','installment_no','due_date','payment_date',
        'amount_due','amount_paid','penalty_amount','status','payment_method',
        'reference_number','is_late','crib_flagged','notes'
    ];

    public function loan() { return $this->belongsTo(Loan::class); }

    public function isLate() {
        if(!$this->payment_date || !$this->due_date) return false;
        return Carbon::parse($this->payment_date)->gt(Carbon::parse($this->due_date));
    }

    public function getOutstandingAttribute() {
        return $this->amount_due - $this->amount_paid;
    }
}
