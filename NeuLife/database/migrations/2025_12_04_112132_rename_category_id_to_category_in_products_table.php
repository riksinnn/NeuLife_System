<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if foreign key exists before trying to drop it
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'products' 
            AND CONSTRAINT_NAME = 'products_category_id_foreign'
        ");
        
        Schema::table('products', function (Blueprint $table) use ($foreignKeys) {
            // Step 1: Drop the foreign key constraint if it exists
            if (count($foreignKeys) > 0) {
                $table->dropForeign('products_category_id_foreign');
            }
            
            // Step 2: Rename the column from category_id to category if it exists
            if (Schema::hasColumn('products', 'category_id')) {
                $table->renameColumn('category_id', 'category');
            }
        });
    
        Schema::table('products', function (Blueprint $table) {
            // Step 3: Change the column type to VARCHAR (string)
            $table->string('category', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Reverse the data type change first (if possible, though this may fail if data is non-numeric)
            // For safety, you might just need to rename it back.
            $table->integer('category')->change();
        });

        Schema::table('products', function (Blueprint $table) {
            // Rename the column back
            $table->renameColumn('category', 'category_id');
        });
    }
};
