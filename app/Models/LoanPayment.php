<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'client_id',
        'bank',
        'branch',
        'account_number',
        'paid_date',
        'paid_by',
        'document',
        'amount',
    ];

    public function loan() {
        return $this->belongsTo(Loan::class);
    }

    public function client() {
        return $this->belongsTo(Client::class);
    }
}
