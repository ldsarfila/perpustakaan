<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Enums\BookCondition;

/**
 * Class Book
 * 
 * @package App\Models
 */
class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'isbn',
        'title',
        'slug',
        'description',
        'author_id',
        'author_name',
        'publisher',
        'published_year',
        'language',
        'stock',
        'available_stock',
        'condition',
        'price',
        'cover_image',
        'file_path',
        'category_id',
        'rack_id',
        'is_digital',
        'is_active',
    ];

    protected $casts = [
        'published_year' => 'integer',
        'stock' => 'integer',
        'available_stock' => 'integer',
        'price' => 'decimal:2',
        'is_digital' => 'boolean',
        'is_active' => 'boolean',
        'condition' => BookCondition::class,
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

        static::creating(function ($book) {
            if (empty($book->slug)) {
                $book->slug = Str::slug($book->title);
            }
        });
    }

    /**
     * Get the category of the book.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the rack where the book is located.
     */
    public function rack(): BelongsTo
    {
        return $this->belongsTo(Rack::class);
    }

    /**
     * Get the author (if user).
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Get all transaction details for this book.
     */
    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Scope for active books.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    /**
     * Scope for available books.
     */
    public function scopeAvailable($query)
    {
        return $query->where('available_stock', '>', 0);
    }

    /**
     * Scope by category.
     */
    public function scopeCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Check if book is available.
     */
    public function isAvailable(): bool
    {
        return $this->available_stock > 0 && $this->is_active;
    }

    /**
     * Get full author name.
     */
    public function getFullAuthorNameAttribute(): string
    {
        return $this->author_name ?? ($this->author ? $this->author->name : 'Unknown');
    }

    /**
     * Get cover image URL.
     */
    public function getCoverImageUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/default-book-cover.png');
    }

    /**
     * Decrease stock.
     */
    public function decreaseStock(int $quantity = 1): bool
    {
        if ($this->available_stock >= $quantity) {
            $this->available_stock -= $quantity;
            $this->save();
            
            // Update rack stock if applicable
            if ($this->rack) {
                $this->rack->updateStock(-$quantity);
            }
            
            return true;
        }
        return false;
    }

    /**
     * Increase stock.
     */
    public function increaseStock(int $quantity = 1): void
    {
        $this->available_stock += $quantity;
        $this->save();
        
        // Update rack stock if applicable
        if ($this->rack) {
            $this->rack->updateStock($quantity);
        }
    }
}
