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
        Schema::create('item_options', function (Blueprint $table) {
            $table->id()->comment('商品オプションID');
            $table->integer('item_quantity')->default(0)->comment('在庫数');
            $table->integer('display_order')->default(0)->comment('表示順');
            $table->boolean('is_displayable')->default(true)->comment('表示フラグ');
            $table->unsignedBigInteger('item_id')->comment('商品ID');
            $table->unsignedBigInteger('color_id')->nullable()->comment('カラーID');
            $table->unsignedBigInteger('size_id')->nullable()->comment('サイズID');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_options');
    }
};
