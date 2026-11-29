<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'description', 'image'];
}
