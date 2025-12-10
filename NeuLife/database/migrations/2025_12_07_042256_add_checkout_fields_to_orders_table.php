<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {

            if (!Schema::hasColumn('orders', 'full_name')) {
                $table->string('full_name')->nullable();
            }

            if (!Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (!Schema::hasColumn('orders', 'email')) {
                $table->string('email')->nullable();
            }

            if (!Schema::hasColumn('orders', 'address')) {
                $table->string('address')->nullable();
            }

            if (!Schema::hasColumn('orders', 'shipping_method')) {
                $table->string('shipping_method')->nullable();
            }

            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'phone',
                'email',
                'address',
                'shipping_method',
                'payment_method',
            ]);
        });
    }

};
