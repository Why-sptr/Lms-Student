<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignmentSubmission extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    CONST STATUS_SUBMITTED = 'SUBMITTED';
    CONST STATUS_GRADED = 'GRADED';
    const STATUS_LATE = 'LATE';

    protected $fillable = [
        'assignment_id',
        'student_id',
        'submitted_at',
        'score',
        'status',
        'feedback',
        'file_path',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers()
    {
        return $this->hasMany(AssignmentAnswer::class, 'submission_id');
    }
}
