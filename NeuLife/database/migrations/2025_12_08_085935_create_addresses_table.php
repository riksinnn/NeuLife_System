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
        Schema::create('addresses', function (Blueprint $table) {
            // Primary key for the addresses table
            $table->id();

            // Foreign key linking the address to a user. If the user is deleted, all their addresses are deleted.
            $table->foreignId('user_id')
                  ->constrained() // Assumes a 'users' table exists
                  ->onDelete('cascade');

            // Friendly name for the address (e.g., "Home", "Office")
            $table->string('name', 50);
            
            // The name of the person receiving the package
            $table->string('recipient', 100);

            // Primary address line (street, house number, apartment)
            $table->string('line1');
            
            // City or Municipality
            $table->string('city', 100);
            
            // Postal or Zip Code
            $table->string('zip', 20);
            
            // Contact phone number
            $table->string('phone', 15);

            // Flag to denote the default shipping address. Default is false.
            $table->boolean('is_default')->default(false);

            // Timestamps (created_at and updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};