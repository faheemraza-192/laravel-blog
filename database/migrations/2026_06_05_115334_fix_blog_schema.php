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
            DB::statement('ALTER TABLE `categories_table` MODIFY `id` INT UNSIGNED NOT NULL AUTO_INCREMENT');
            DB::statement('ALTER TABLE `categories_table` MODIFY `name` VARCHAR(255) NOT NULL, MODIFY `created_at` TIMESTAMP NULL DEFAULT NULL, MODIFY `updated_at` TIMESTAMP NULL DEFAULT NULL');
        }

        if (Schema::hasTable('posts_table')) {
            if (! Schema::hasColumn('posts_table', 'id')) {
                DB::statement('ALTER TABLE `posts_table` ADD `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST');
            } else {
                DB::statement('ALTER TABLE `posts_table` MODIFY `id` INT NOT NULL AUTO_INCREMENT');
            }

            if (! Schema::hasColumn('posts_table', 'category_id')) {
                DB::statement('ALTER TABLE `posts_table` ADD `category_id` INT UNSIGNED NULL AFTER `content`');
            } else {
                DB::statement('ALTER TABLE `posts_table` MODIFY `category_id` INT UNSIGNED NULL');
            }

            if (Schema::hasColumn('posts_table', 'category_id') && Schema::hasTable('categories_table')) {
                $foreignKeyExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'posts_table' AND COLUMN_NAME = 'category_id' AND REFERENCED_TABLE_NAME = 'categories_table' AND REFERENCED_COLUMN_NAME = 'id'");

                if (! $foreignKeyExists) {
                    DB::statement('ALTER TABLE `posts_table` ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories_table`(`id`) ON DELETE SET NULL');
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('posts_table')) {
            if (Schema::hasColumn('posts_table', 'category_id')) {
                $foreignKeyExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'posts_table' AND COLUMN_NAME = 'category_id' AND REFERENCED_TABLE_NAME = 'categories_table' AND REFERENCED_COLUMN_NAME = 'id'");

                if ($foreignKeyExists) {
                    DB::statement('ALTER TABLE `posts_table` DROP FOREIGN KEY `posts_category_id_foreign`');
                }

                DB::statement('ALTER TABLE `posts_table` DROP COLUMN `category_id`');
            }

            DB::statement('ALTER TABLE `posts_table` MODIFY `id` INT NOT NULL');
        }

        if (Schema::hasTable('categories_table')) {
            DB::statement('ALTER TABLE `categories_table` MODIFY `id` INT NOT NULL');
            DB::statement('ALTER TABLE `categories_table` MODIFY `name` INT(255) NOT NULL, MODIFY `created_at` INT(11) NOT NULL, MODIFY `updated_at` INT(11) NOT NULL');
        }
    }
};
