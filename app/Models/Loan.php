<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'customer_id',
        'approved_by',
        'amount',
        'amount_remaining',
        'status',
        'repayment_frequency',
        'installment_count',
        'installment_amount',
        'disbursed_at',
        'due_date',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'amount_remaining' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'disbursed_at' => 'date',
        'due_date' => 'date',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'active' => 'Active',
        'completed' => 'Completed',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class);
    }

    public function totalRepaid(): float
    {
        return (float) $this->repayments()->sum('amount');
    }
}
