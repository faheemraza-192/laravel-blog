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
        if (Schema::hasTable('categories_table')) {
            DB::statement('ALTER TABLE `categories_table` MODIFY `id` INT NOT NULL AUTO_INCREMENT, ADD PRIMARY KEY (`id`)');
        }

        if (Schema::hasTable('posts_table')) {
            if (!Schema::hasColumn('posts_table', 'id')) {
                DB::statement('ALTER TABLE `posts_table` ADD `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
            }

            DB::statement('ALTER TABLE `posts_table` MODIFY `title` TEXT NOT NULL, MODIFY `content` TEXT NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts_table')) {
            DB::statement('ALTER TABLE `posts_table` MODIFY `title` INT(11) NOT NULL, MODIFY `content` INT(11) NOT NULL');

            if (Schema::hasColumn('posts_table', 'id')) {
                DB::statement('ALTER TABLE `posts_table` DROP PRIMARY KEY, DROP COLUMN `id`');
            }
        }

        if (Schema::hasTable('categories_table')) {
            DB::statement('ALTER TABLE `categories_table` DROP PRIMARY KEY, MODIFY `id` INT NOT NULL');
        }
    }
};
