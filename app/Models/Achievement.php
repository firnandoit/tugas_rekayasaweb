<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['title', 'level', 'year', 'student_name', 'image'];
}
