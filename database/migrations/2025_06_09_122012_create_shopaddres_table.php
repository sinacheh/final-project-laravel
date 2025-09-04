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
        Schema::create('shopaddres', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name',255);
            $table->string('address');
            $table->string('phone',255);      
            $table->string('admin_id',11)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopaddres');
    }
};
