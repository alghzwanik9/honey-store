<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property float $price
 * @property int $stock
 * @property string|null $image_url
 * @property float|null $weight
 * @property int|null $category_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Product extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function booted()
    {
        $flush = fn () => app(\App\Services\CatalogService::class)->clearCache();

        static::saved(function ($product) use ($flush) {
            if ($product->isDirty('image_url') && $product->image_url) {
                $path = \Illuminate\Support\Facades\Storage::disk('public')->path($product->image_url);
                if (file_exists($path)) {
                    \Spatie\LaravelImageOptimizer\Facades\ImageOptimizer::optimize($path);
                }
            }

            $flush();
        });

        static::deleted($flush);
    }
}
