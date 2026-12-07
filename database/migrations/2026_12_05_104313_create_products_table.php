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
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('unit');
            $table->string('sell_unit')->nullable();
            $table->string('package_detail')->nullable();
            $table->string('variant_label')->nullable();
            $table->string('usage_note')->nullable();
            $table->integer('price');
            $table->string('stock_status')->default('ready'); // ready | preorder | out_of_stock
            $table->string('icon')->default('dupa');
            $table->string('image_path')->nullable();
            $table->text('description')->nullable();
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
