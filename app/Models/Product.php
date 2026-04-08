<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'stock', 'sold_count', 'category_id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::created(fn($q) => Cache::tags(['products'])->flush());
        static::updated(fn($q) => Cache::tags(['products'])->flush());
        static::deleted(fn($q) => Cache::tags(['products'])->flush());
    }
}
