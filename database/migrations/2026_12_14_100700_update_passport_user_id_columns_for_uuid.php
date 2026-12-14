<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oauth_auth_codes', function (Blueprint $table) {
            $table->char('user_id', 36)->change();
        });

        Schema::table('oauth_access_tokens', function (Blueprint $table) {
            $table->char('user_id', 36)->nullable()->change();
        });

        Schema::table('oauth_device_codes', function (Blueprint $table) {
            $table->char('user_id', 36)->nullable()->change();
        });
    }

    public function down(): void
    {
        foreach (['oauth_auth_codes', 'oauth_access_tokens', 'oauth_device_codes'] as $tableName) {
            if (DB::table($tableName)->whereNotNull('user_id')->exists()) {
                throw new \RuntimeException('Cannot revert Passport UUID user IDs while user tokens exist.');
            }
        }

        Schema::table('oauth_auth_codes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->change();
        });

        Schema::table('oauth_access_tokens', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('oauth_device_codes', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }
};
