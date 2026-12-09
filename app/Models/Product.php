<?php

namespace App\Models;

use App\Services\CatalogService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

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
 * @property Carbon $created_at
 * @property Carbon $updated_at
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

    public function effectivePrice(): float
    {
        return $this->sale_price > 0 ? (float) $this->sale_price : (float) $this->price;
    }

    public function displayImageUrl(): string
    {
        $path = $this->image_url ?: $this->category?->image;

        if ($path) {
            return Str::startsWith($path, ['http://', 'https://', '/'])
                ? $path
                : Storage::url($path);
        }

        return asset('images/jar-plain.png');
    }

    protected static function booted()
    {
        $flush = fn () => app(CatalogService::class)->clearCache();

        static::saved(function ($product) use ($flush) {
            if ($product->isDirty('image_url') && $product->image_url) {
                $path = Storage::disk('public')->path($product->image_url);
                if (file_exists($path)) {
                    ImageOptimizer::optimize($path);
                }
            }

            $flush();
        });

        static::deleted($flush);
    }
}
