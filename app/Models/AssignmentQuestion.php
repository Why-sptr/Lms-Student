<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignmentQuestion extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    CONST QUESTION_TYPE_MULTIPLE_CHOICE = 'MULTIPLE_CHOICE';
    CONST QUESTION_TYPE_ESSAY = 'ESSAY';

    protected $fillable = [
        'assignment_id',
        'question_text',
        'question_type',
        'order_no',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }

    public function options()
    {
        return $this->hasMany(AssignmentOption::class, 'question_id');
    }

    public function answers()
    {
        return $this->hasMany(AssignmentAnswer::class, 'question_id');
    }
}
