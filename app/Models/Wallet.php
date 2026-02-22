<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = ['user_id', 'balance', 'total_deposited', 'total_spent'];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_deposited' => 'decimal:2',
        'total_spent' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->orderBy('created_at', 'desc');
    }

    public function deduct(float $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $notes = null, ?int $createdBy = null): WalletTransaction
    {
        $this->balance -= $amount;
        $this->total_spent += $amount;
        $this->save();

        return $this->transactions()->create([
            'type' => $type,
            'amount' => -$amount,
            'balance_after' => $this->balance,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => $createdBy,
        ]);
    }

    public function add(float $amount, string $type, ?string $referenceType = null, ?int $referenceId = null, ?string $notes = null, ?int $createdBy = null): WalletTransaction
    {
        $this->balance += $amount;
        if ($type === 'deposit' || $type === 'loan_disbursement') {
            $this->total_deposited += $amount;
        }
        $this->save();

        return $this->transactions()->create([
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $this->balance,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => $createdBy,
        ]);
    }
}
