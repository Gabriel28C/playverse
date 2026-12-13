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
        Schema::table('games', function (Blueprint $table) {
            $table->string('developer', 120)->nullable()->after('description');
            $table->string('publisher', 120)->nullable()->after('developer');
            $table->date('release_date')->nullable()->after('publisher');
            $table->json('platforms')->nullable()->after('release_date');
            $table->string('official_url')->nullable()->after('platforms');
            $table->json('system_requirements')->nullable()->after('official_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn([
                'developer',
                'publisher',
                'release_date',
                'platforms',
                'official_url',
                'system_requirements',
            ]);
        });
    }
};
