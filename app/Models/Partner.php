<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'logo', 'url'];
}
