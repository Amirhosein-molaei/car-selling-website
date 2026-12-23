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
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('post_id')->nullable()->change();
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('national_code', 10)->nullable()->unique()->after('last_name');
            $table->unique('phone');
        });

        Schema::table('super_admins', function (Blueprint $table) {
            $table->boolean('is_owner')->default(false)->after('user_id');
        });

        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->index();
            $table->string('code', 6);
            $table->string('intent', 20)->default('user');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_codes');

        Schema::table('super_admins', function (Blueprint $table) {
            $table->dropColumn('is_owner');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['national_code']);
            $table->dropUnique(['phone']);
            $table->dropColumn(['first_name', 'last_name', 'national_code']);
        });
    }
};
