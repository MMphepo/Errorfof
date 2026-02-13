<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'certificate_id',
        'owner_name',
        'course',
        'issued_at'
    ];
}
