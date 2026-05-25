<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int    $id
 * @property string $sku
 * @property string $name
 * @property float  $price
 * @property int    $qty
 * @property bool   $is_active
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku', 'name', 'slug', 'description', 'price', 'qty', 'category_id', 'is_active',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'qty'       => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('qty', '>', 0);
    }

    public function isAvailable(int $requested = 1): bool
    {
        return $this->is_active && $this->qty >= $requested;
    }
}
