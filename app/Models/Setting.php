<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'label', 'value', 'type'];

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget('settings.all');

        static::saved($flush);
        static::deleted($flush);
    }
}
