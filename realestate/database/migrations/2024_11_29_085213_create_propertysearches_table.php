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
        Schema::create('propertysearches', function (Blueprint $table) {
            $table->id();  // Auto-incrementing ID
            $table->string('property_id');
            $table->string('user_id');
            $table->string('ip_address')->nullable();
            $table->string('city')->nullable();
            $table->string('property_status');  // Status (buy/rent)
            $table->string('address')->nullable();
            $table->string('ptype_id');
            $table->string('lowest_price')->nullable();  
            $table->string('max_price')->nullable();
            $table->string('state');  // State where the property is located
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->timestamps();  // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propertysearches');
    }
};
