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
        Schema::create('posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignUuid('car_id')->constrained('cars')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('color')->comment('car_color');
            $table->bigInteger('price')->nullable();
            $table->string('phone')->nullable();
            $table->string('city');
            $table->tinyInteger('has_painting')->comment('0->no, 1->yes');
            $table->tinyInteger('status')
            ->comment('1->available, 0->unavailable')->default(1);

            $table->tinyInteger('soled')->comment('1->yes, 0->no')->default(0);
            $table->tinyInteger('cancelled')->comment('1->yes, 0->no')->default(0);
            $table->tinyInteger('cancellation_reason')
            ->comment('1->soled_in_site, 2->soled_somewhere_else , 2->not_enough_views, 3->changing_mind, 4->other_reaseons')
            ->nullable();

            $table->text('options')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
