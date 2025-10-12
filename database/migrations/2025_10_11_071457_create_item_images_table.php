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
        Schema::create('item_images', function (Blueprint $table) {
            $table->id()->comment('商品画像ID');
            $table->string('image',1024)->comment('画像ファイル名');
            $table->unsignedBigInteger('item_id')->comment('商品ID');
            $table->string('image_alt')->nullable()->comment('画像説明');
            $table->integer('display_order')->default(0)->comment('掲載表示順');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_images');
    }
};
