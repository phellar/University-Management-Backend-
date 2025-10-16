<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class results extends Model
{
    use HasFactory;
    protected $fillable = [
        'Matriculation_number',
        'Department',
        'Course_title',
        'Course_code',
        'Level',
        'CA',
        'Exam',
        'Total',
        'Grade',
        'Semester',
        'Session',
        'GPA',
    ];
}
