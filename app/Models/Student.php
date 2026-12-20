<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
            'admission_no',
                    'first_name',
                            'last_name',
                                    'gender',
                                            'class_name',
                                                    'academic_year',
                                                            'parent_name',
                                                                    'parent_phone',
                                                                        ];
                                                                                                                                        }