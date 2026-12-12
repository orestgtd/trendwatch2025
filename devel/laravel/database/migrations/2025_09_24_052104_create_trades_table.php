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
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->string('security_number');
            $table->string('symbol');
            $table->string('description');
            $table->string('trade_number')->unique();
            $table->date('transaction_date');
            $table->string('trade_action');
            $table->string('position_effect');
            $table->integer('trade_quantity');
            $table->string('unit_type');
            $table->string('unit_price_amount');
            $table->string('unit_price_currency');
            $table->string('commission_amount');
            $table->string('commission_currency');
            $table->string('us_tax_amount');
            $table->string('us_tax_currency');
            $table->date('expiration_date')->nullable();
            $table->string('assigned_option')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
