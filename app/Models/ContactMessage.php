<?php

namespace App\Models;

use App\Models\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use LogsAdminActivity;

    protected $fillable = ['name', 'email', 'subject', 'message', 'is_read'];

    protected $casts = ['is_read' => 'boolean'];
}
