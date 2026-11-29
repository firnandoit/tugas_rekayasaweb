<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['title', 'file', 'category', 'download_count'];
}
