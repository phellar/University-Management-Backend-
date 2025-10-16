<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lecturers extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'department',
        'faculty',
        'staff_id',
        'rank',
        'course_assigned',
        'phone_number',
    ];
}
