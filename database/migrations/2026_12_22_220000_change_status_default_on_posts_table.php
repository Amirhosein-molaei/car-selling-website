<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->tinyInteger('status')
                ->comment('1->approved, 0->not_approved')
                ->default(0)
                ->change();
        });

        DB::table('posts')->update(['status' => 0]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->tinyInteger('status')
                ->comment('1->available, 0->unavailable')
                ->default(1)
                ->change();
        });
    }
};
