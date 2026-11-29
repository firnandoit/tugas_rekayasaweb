<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gallery extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['title', 'slug', 'cover', 'description'];

    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
