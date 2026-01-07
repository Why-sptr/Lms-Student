<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            // Drop old columns if they exist
            if (Schema::hasColumn('assignments', 'question_text')) {
                $table->dropColumn('question_text');
            }
            
            // Add new columns for assignment structure
            if (!Schema::hasColumn('assignments', 'title')) {
                $table->string('title')->after('course_class_id');
            }
            if (!Schema::hasColumn('assignments', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
            if (!Schema::hasColumn('assignments', 'due_date')) {
                $table->dateTime('due_date')->nullable()->after('description');
            }
            if (!Schema::hasColumn('assignments', 'max_score')) {
                $table->integer('max_score')->default(100)->after('due_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['title', 'description', 'due_date', 'max_score']);
            $table->text('question_text')->nullable();
        });
    }
};
