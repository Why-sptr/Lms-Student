<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'certificate_number',
        'student_id',
        'course_class_id',
        'issued_at',
        'file_path',
    ];
}
