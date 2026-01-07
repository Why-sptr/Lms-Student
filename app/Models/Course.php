<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    CONST LEVEL_BEGINNER = 'BEGINNER';
    CONST LEVEL_INTERMEDIATE = 'INTERMEDIATE';
    CONST LEVEL_ADVANCED = 'ADVANCED';

    CONST STATUS_DRAFT = 'DRAFT';
    CONST STATUS_PUBLISHED = 'PUBLISHED';

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'thumbnail',
        'level',
        'status',
        'creator_id',
        'creator_type',
    ];

    /**
     * Get the category that owns the course.
     */
    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'category_id');
    }

    /**
     * Get the creator (Admin/Teacher) of the course.
     */
    public function creator()
    {
        return $this->morphTo();
    }

    /**
     * Get course classes.
     */
    public function classes()
    {
        return $this->hasMany(CourseClass::class, 'course_id');
    }

    /**
     * Get all modules for the course through classes.
     */
    public function modules()
    {
        return $this->hasManyThrough(Module::class, CourseClass::class, 'course_id', 'course_class_id');
    }

    /**
     * Get all assignments for the course through classes.
     */
    public function assignments()
    {
        return $this->hasManyThrough(Assignment::class, CourseClass::class, 'course_id', 'course_class_id');
    }

    /**
     * Get the enrollments for the course through course classes.
     */
    public function enrollments()
    {
        return $this->hasManyThrough(Enrollment::class, CourseClass::class, 'course_id', 'course_class_id');
    }
}
