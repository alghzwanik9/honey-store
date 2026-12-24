<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $guarded = [];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted(): void
    {
        static::saved(fn() => Cache::forget('nav_honey_categories'));
        static::deleted(fn() => Cache::forget('nav_honey_categories'));
    }
}
