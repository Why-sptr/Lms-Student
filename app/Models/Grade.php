<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'course_class_id',
        'student_id',
        'assignment_id',
        'score',
        'graded_by',
        'graded_at',
        'feedback',
    ];
}
