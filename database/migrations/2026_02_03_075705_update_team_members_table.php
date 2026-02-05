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
        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('file'); // Remove file upload
            $table->json('address')->nullable();
            $table->json('reception_days')->nullable();
            $table->json('biography')->nullable(); // Rich Text description
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('file')->nullable();
            $table->dropColumn(['address', 'reception_days', 'biography']);
        });
    }
};
