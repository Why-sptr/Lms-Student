<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('course_class_id');
            $table->foreignUuid('student_id');
            $table->date('enroll_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('progress_percentage')->default(0);
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->foreignUuid('certificate_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
