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
        Schema::table('applications', function (Blueprint $table) {
            if (!Schema::hasColumn('applications', 'full_name')) {
                $table->string('full_name')->after('vacancy_id');
            }
            if (!Schema::hasColumn('applications', 'phone')) {
                $table->string('phone')->after('full_name');
            }
            if (!Schema::hasColumn('applications', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('applications', 'resume')) {
                $table->string('resume')->after('email');
            }
            if (!Schema::hasColumn('applications', 'message')) {
                $table->text('message')->nullable()->after('resume');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $columns = ['full_name', 'phone', 'email', 'resume', 'message'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('applications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
