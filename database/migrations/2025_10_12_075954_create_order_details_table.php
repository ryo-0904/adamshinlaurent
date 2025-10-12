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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id()->comment('注文明細ID');
            $table->unsignedInteger('order_quantity')->default(1)->comment('注文数量');
            $table->integer('before_tax_purchase_price')->comment('税抜購入価格');
            $table->integer('purchase_price')->comment('税込購入価格');
            $table->unsignedBigInteger('order_id')->comment('注文ID');
            $table->unsignedBigInteger('item_option_id')->comment('商品オプションID');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
