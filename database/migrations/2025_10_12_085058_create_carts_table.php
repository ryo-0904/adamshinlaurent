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
        Schema::create('carts', function (Blueprint $table) {
            $table->id()->comment('カートID');
            $table->unsignedInteger('carts_quantity')->default(1)->comment('カート数量');
            $table->unsignedBigInteger('item_id')->comment('商品ID');
            $table->unsignedBigInteger('size_id')->comment('サイズID');
            $table->unsignedBigInteger('color_id')->comment('カラーID');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
