<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Class Rack
 * 
 * @package App\Models
 */
class Rack extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'location',
        'capacity',
        'current_stock',
        'description',
        'is_active',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'current_stock' => 'integer',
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

        static::creating(function ($rack) {
            if (empty($rack->code)) {
                $rack->code = 'R-' . strtoupper(Str::random(4));
            }
        });
    }

    /**
     * Get all books on this rack.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Scope for active racks.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    /**
     * Get available capacity.
     */
    public function getAvailableCapacityAttribute(): int
    {
        return $this->capacity - $this->current_stock;
    }

    /**
     * Check if rack is full.
     */
    public function isFull(): bool
    {
        return $this->current_stock >= $this->capacity;
    }

    /**
     * Update current stock.
     */
    public function updateStock(int $quantity): void
    {
        $this->current_stock = max(0, $this->current_stock + $quantity);
        $this->save();
    }
}
