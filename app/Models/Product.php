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

    public function getSafeDescriptionAttribute(): string
    {
        $html = (string) ($this->description ?? '');
        if ($html === '') {
            return '';
        }

        if (class_exists(\Symfony\Component\HtmlSanitizer\HtmlSanitizer::class)) {
            $config = (new \Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowAttribute('href', 'a')
                ->allowLinkSchemes(['https', 'http', 'mailto']);

            return (new \Symfony\Component\HtmlSanitizer\HtmlSanitizer($config))->sanitize($html);
        }

        return strip_tags($html, '<p><br><ul><ol><li><strong><em><b><i><h3><h4>');
    }

    protected static function booted()
    {
        static::saved(function ($product) {
            if ($product->isDirty('image_url') && $product->image_url) {
                $path = \Illuminate\Support\Facades\Storage::disk('public')->path($product->image_url);
                if (file_exists($path)) {
                    \Spatie\LaravelImageOptimizer\Facades\ImageOptimizer::optimize($path);
                }
            }
        });
    }
}
