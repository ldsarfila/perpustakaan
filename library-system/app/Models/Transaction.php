<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\TransactionStatus;

/**
 * Class Transaction
 * 
 * @package App\Models
 */
class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'transaction_code',
        'member_id',
        'user_id',
        'type',
        'status',
        'borrow_date',
        'due_date',
        'return_date',
        'loan_duration_days',
        'actual_duration_days',
        'is_late',
        'late_days',
        'fine_amount',
        'fine_paid',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'loan_duration_days' => 'integer',
        'actual_duration_days' => 'integer',
        'is_late' => 'boolean',
        'late_days' => 'integer',
        'fine_amount' => 'decimal:2',
        'fine_paid' => 'boolean',
        'status' => TransactionStatus::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->transaction_code)) {
                $year = date('Y');
                $lastTransaction = self::whereYear('created_at', $year)
                    ->orderBy('id', 'desc')
                    ->first();
                
                $nextNumber = $lastTransaction ? intval(substr($lastTransaction->transaction_code, -4)) + 1 : 1;
                $transaction->transaction_code = 'TRX-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }

            if (empty($transaction->borrow_date)) {
                $transaction->borrow_date = now();
            }
        });
    }

    /**
     * Get the member for this transaction.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the user who processed this transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transaction details.
     */
    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Get associated fines.
     */
    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    /**
     * Scope by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for overdue transactions.
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'borrowed')
                     ->where('due_date', '<', now());
    }

    /**
     * Scope for active borrowings.
     */
    public function scopeActiveBorrowings($query)
    {
        return $query->whereIn('status', ['borrowed', 'pending']);
    }

    /**
     * Check if transaction is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === TransactionStatus::BORROWED && 
               $this->due_date->isPast();
    }

    /**
     * Calculate late days.
     */
    public function calculateLateDays(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        $returnDate = $this->return_date ?? now();
        return max(0, $this->due_date->diffInDays($returnDate));
    }

    /**
     * Update transaction status.
     */
    public function updateStatus(string $status): void
    {
        $this->status = $status;
        
        if ($status === TransactionStatus::RETURNED->value) {
            $this->return_date = now();
            $this->actual_duration_days = $this->borrow_date->diffInDays($this->return_date);
            
            if ($this->isOverdue()) {
                $this->is_late = true;
                $this->late_days = $this->calculateLateDays();
            }
        }
        
        $this->save();
    }

    /**
     * Get books in this transaction.
     */
    public function getBooksAttribute()
    {
        return $this->details->map(function ($detail) {
            return $detail->book;
        });
    }
}
