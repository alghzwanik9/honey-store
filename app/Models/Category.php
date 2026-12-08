<?php

namespace App\Models;

use App\Services\CatalogService;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        $flush = fn () => app(CatalogService::class)->clearCache();
        static::saved($flush);
        static::deleted($flush);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
