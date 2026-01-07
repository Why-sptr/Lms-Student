<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    CONST QUESTION_TYPE_ASSIGNMENT = 'ASSIGNMENT';
    CONST QUESTION_TYPE_QUIZ = 'QUIZ';
    CONST QUESTION_TYPE_EXAM = 'EXAM';

    protected $fillable = [
        'course_class_id',
        'title',
        'description',
        'question_type',
        'due_date',
        'max_score',
        'order_no',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class, 'course_class_id');
    }

    public function questions()
    {
        return $this->hasMany(AssignmentQuestion::class, 'assignment_id');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class, 'assignment_id');
    }
}
