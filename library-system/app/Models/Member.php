<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Class Member
 * 
 * @package App\Models
 */
class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_code',
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'identity_number',
        'member_type',
        'institution',
        'join_date',
        'expiry_date',
        'qr_code',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'join_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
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

        static::creating(function ($member) {
            if (empty($member->member_code)) {
                $year = date('Y');
                $lastMember = self::whereYear('created_at', $year)
                    ->orderBy('id', 'desc')
                    ->first();
                
                $nextNumber = $lastMember ? intval(substr($lastMember->member_code, -4)) + 1 : 1;
                $member->member_code = 'MEM-' . $year . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            }

            if (empty($member->join_date)) {
                $member->join_date = now();
            }
        });
    }

    /**
     * Get the user associated with this member.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all transactions for this member.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get all fines for this member.
     */
    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    /**
     * Get all payments for this member.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all notifications for this member.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Scope for active members.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    /**
     * Scope by member type.
     */
    public function scopeType($query, string $type)
    {
        return $query->where('member_type', $type);
    }

    /**
     * Check if membership is expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    /**
     * Check if member is active and not expired.
     */
    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    /**
     * Get QR code URL.
     */
    public function getQrCodeUrlAttribute(): ?string
    {
        if ($this->qr_code) {
            return asset('storage/' . $this->qr_code);
        }
        return null;
    }

    /**
     * Get currently borrowed books count.
     */
    public function getCurrentlyBorrowedCountAttribute(): int
    {
        return $this->transactions()
            ->where('status', 'borrowed')
            ->count();
    }

    /**
     * Get total fines pending.
     */
    public function getPendingFinesAmountAttribute(): float
    {
        return $this->fines()
            ->where('status', 'pending')
            ->sum('amount');
    }
}
