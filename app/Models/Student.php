<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'class', 'marks', 'admission_no', 'gender', 'date_of_birth', 'parent_name', 'parent_phone', 'address'];
}
