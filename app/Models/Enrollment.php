<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'course_class_id',
        'student_id',
        'enroll_date',
        'is_active',
        'progress_percentage',
        'final_grade',
        'certificate_id',
    ];

    protected $casts = [
        'enroll_date' => 'datetime',
        'is_active' => 'boolean',
        'progress_percentage' => 'decimal:2',
        'final_grade' => 'decimal:2',
    ];

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class, 'course_class_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function certificate()
    {
        return $this->belongsTo(Certificate::class, 'certificate_id');
    }
}
