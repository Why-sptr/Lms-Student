<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\CourseClass;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('course_classes', function (Blueprint $table) {
            $table->string('status')->default(CourseClass::STATUS_ACTIVE)->change();
            $table->uuid('teacher_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('course_classes', function (Blueprint $table) {
            $table->string('status')->default(null)->change();
            $table->uuid('teacher_id')->nullable(false)->change();
        });
    }
};