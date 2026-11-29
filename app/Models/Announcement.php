<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['title', 'content', 'file', 'start_date', 'end_date'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
}
