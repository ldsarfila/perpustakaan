<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Fine
 * 
 * @package App\Models
 */
class Fine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transaction_id',
        'member_id',
        'amount',
        'late_days',
        'status',
        'due_date',
        'paid_date',
        'paid_by',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'late_days' => 'integer',
        'due_date' => 'date',
        'paid_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the transaction for this fine.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the member for this fine.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the user who processed the payment.
     */
    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    /**
     * Scope by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for pending fines.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Mark fine as paid.
     */
    public function markAsPaid(int $userId, ?string $paymentMethod = 'cash'): void
    {
        $this->status = 'paid';
        $this->paid_date = now();
        $this->paid_by = $userId;
        $this->payment_method = $paymentMethod;
        $this->save();
    }

    /**
     * Waive the fine.
     */
    public function waive(): void
    {
        $this->status = 'waived';
        $this->save();
    }
}
