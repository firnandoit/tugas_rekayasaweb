<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'graduation_year', 'message', 'photo'];
}
