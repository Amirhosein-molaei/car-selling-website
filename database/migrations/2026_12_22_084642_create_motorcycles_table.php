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
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('model')->nullable();
            $table->foreignUuid('company_id')
            ->constrained('companies')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('year');

            $table->string('weight');            
            $table->tinyInteger('gearbox');
            $table->tinyInteger('fuel_type')
            ->comment('1->gasoline, 2->diesel, 3->Dual-fuel
            , 4->electric, 5->hybrid, 6->EREV');

            $table->string('powertrain');
            $table->String('engine_displacement');
            $table->string('horse_power');
            $table->string('torque');
            $table->tinyInteger('status')->default(1)->comment('1->available, 0->unavailable');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
