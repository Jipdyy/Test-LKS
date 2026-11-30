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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('restrict');
            // $table->foreignId('user_id')
            //       ->constrained('users')
            //       ->onDelete('cascade');
            $table->string('sku', 30)->unique();
            $table->string('name', 120);
            $table->unsignedInteger('stock')->default('0');
            $table->string('unit', 20);
            $table->unsignedBigInteger('purchase');
            $table->unsignedBigInteger('selling');
            $table->date('expired')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
