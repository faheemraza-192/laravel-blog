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
        if (Schema::hasColumn('posts_table', 'time')) {
            Schema::table('posts_table', function (Blueprint $table) {
                $table->dropColumn('time');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('posts_table', 'time')) {
            Schema::table('posts_table', function (Blueprint $table) {
                $table->date('time')->nullable()->after('category_id');
            });
        }
    }
};
