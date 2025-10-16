<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    use HasFactory;
    protected $fillable =[
        'Course_title',
        'Course_code',
        'Semester',
        'Academic_session',
        'Credit_unit',
        'Credit_type'
    ];
}
