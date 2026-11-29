<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'description', 'image'];
}
