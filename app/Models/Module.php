<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Module extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    
    CONST TYPE_VIDEO = 'VIDEO';
    CONST TYPE_DOCUMENT = 'DOCUMENT';
    CONST TYPE_TEXT = 'TEXT';

    protected $fillable = [
        'course_class_id',
        'title',
        'type',
        'content',
        'attachment',
        'order_no',
        'is_published',
    ];

    public function courseClass()
    {
        return $this->belongsTo(CourseClass::class, 'course_class_id');
    }
}
