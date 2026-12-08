<?php

namespace App\Models;

use App\Services\StoreSettingsService;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    protected static function booted(): void
    {
        $flush = fn () => app(StoreSettingsService::class)->clearCache();
        static::saved($flush);
        static::deleted($flush);
    }
}
