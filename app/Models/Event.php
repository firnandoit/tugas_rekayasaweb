<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['title', 'description', 'location', 'start_at', 'end_at'];

    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];
}
