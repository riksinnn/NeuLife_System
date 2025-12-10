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
        // Ensure the doctrine/dbal package is installed for the change() method to work.
        Schema::table('products', function (Blueprint $table) {
            // Force the 'category' column to be a string (VARCHAR)
            // If the column name is still 'category_id', you must use that old name here instead.
            $table->string('category', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting this is difficult without knowing the original integer constraints,
        // but for safety during development, you can leave it empty or comment it out.
        // For a proper rollback, it should ideally revert to the original integer type.
    }
};
