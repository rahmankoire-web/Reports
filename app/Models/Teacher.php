<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'staff_number',
        'name',
        'email',
        'phone',
        'gender',
        'specialization',
        'is_active',
    ];
}
