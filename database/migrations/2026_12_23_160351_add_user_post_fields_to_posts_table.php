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
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['car_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->uuid('company_id')->nullable()->change();
            $table->uuid('car_id')->nullable()->change();
            $table->string('brand')->nullable()->after('user_id');
            $table->string('model')->nullable()->after('brand');
            $table->string('year', 20)->nullable()->after('model');
            $table->unsignedInteger('mileage')->nullable()->after('year');
            $table->string('body')->nullable()->after('color');
            $table->string('fuel')->nullable()->after('body');
            $table->string('gearbox')->nullable()->after('fuel');
            $table->string('district')->nullable()->after('city');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('car_id')->references('id')->on('cars')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropForeign(['car_id']);
            $table->dropColumn(['brand', 'model', 'year', 'mileage', 'body', 'fuel', 'gearbox', 'district']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->foreign('company_id')->references('id')->on('companies')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('car_id')->references('id')->on('cars')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }
};
