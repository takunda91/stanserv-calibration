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
        Schema::table('trucks', function (Blueprint $table) {
            $table->dropUnique(['horse_reg']);
            $table->dropUnique(['trailer_reg']);
            $table->string('trailer_reg')->nullable()->change();
            $table->unique(['horse_reg', 'trailer_reg'], 'trucks_horse_trailer_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trucks', function (Blueprint $table) {
            $table->dropUnique('trucks_horse_trailer_unique');
            $table->string('trailer_reg')->nullable(false)->change();
            $table->unique('horse_reg');
            $table->unique('trailer_reg');
        });
    }
};
