<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Polymorphic creator (Admin or Teacher)
            $table->uuid('creator_id')->nullable()->after('status');
            $table->string('creator_type')->nullable()->after('creator_id');
            $table->index(['creator_type', 'creator_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['creator_type', 'creator_id']);
            $table->dropColumn(['creator_id', 'creator_type']);
        });
    }
};
