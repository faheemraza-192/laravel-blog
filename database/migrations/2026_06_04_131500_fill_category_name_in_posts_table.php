<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(
            'UPDATE posts_table p JOIN categories_table c ON p.category_id = c.id SET p.categoryName = c.name WHERE p.categoryName IS NULL'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('UPDATE posts_table SET categoryName = NULL');
    }
};
