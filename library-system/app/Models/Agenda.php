<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Class Agenda
 * 
 * @package App\Models
 */
class Agenda extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'start_date',
        'end_date',
        'location',
        'type',
        'status',
        'created_by',
        'attendees',
        'document_path',
        'is_public',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'attendees' => 'array',
        'is_public' => 'boolean',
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

        static::creating(function ($agenda) {
            if (empty($agenda->slug)) {
                $agenda->slug = Str::slug($agenda->title);
            }
        });
    }

    /**
     * Get the creator of this agenda.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for public agendas.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for upcoming agendas.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())
                     ->whereIn('status', ['draft', 'scheduled']);
    }

    /**
     * Scope for ongoing agendas.
     */
    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
                     ->where(function ($q) {
                         $q->whereNull('end_date')
                           ->orWhere('end_date', '>=', now());
                     })
                     ->where('status', 'ongoing');
    }

    /**
     * Check if agenda is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->start_date->isFuture();
    }

    /**
     * Check if agenda is ongoing.
     */
    public function isOngoing(): bool
    {
        return $this->start_date->isPast() && 
               (!$this->end_date || $this->end_date->isFuture());
    }

    /**
     * Get document URL.
     */
    public function getDocumentUrlAttribute(): ?string
    {
        if ($this->document_path) {
            return asset('storage/' . $this->document_path);
        }
        return null;
    }
}
