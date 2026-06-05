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
        if (Schema::hasColumn('posts_table', 'category_name')) {
            
            if (Schema::hasColumn('posts_table', 'categoryName')) {
                
                \Illuminate\Support\Facades\DB::statement(
                    'UPDATE `posts_table` SET `categoryName` = `category_name` WHERE `categoryName` IS NULL OR `categoryName` = ""'
                );
            }

            Schema::table('posts_table', function (Blueprint $table) {
                $table->dropColumn('category_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('posts_table', 'category_name')) {
            Schema::table('posts_table', function (Blueprint $table) {
                $table->text('category_name')->nullable()->after('time');
            });

            if (Schema::hasColumn('posts_table', 'categoryName')) {
                \Illuminate\Support\Facades\DB::statement(
                    'UPDATE `posts_table` SET `category_name` = `categoryName` WHERE `category_name` IS NULL OR `category_name` = ""'
                );
            }
        }
    }
};
