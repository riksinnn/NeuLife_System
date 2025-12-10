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
        Schema::table('products', function (Blueprint $table) {
            // Increase the length of the 'condition' column to 50 characters 
            // to safely store values like 'Like New' or 'Refurbished'.
            $table->string('condition', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Revert the change (e.g., back to a shorter length if known)
            // If you don't know the original size, this might be left commented out in development.
            // $table->string('condition', 25)->change(); 
        });
    }
};
