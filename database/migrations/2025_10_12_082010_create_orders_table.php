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
        Schema::create('orders', function (Blueprint $table) {
            $table->id()->comment('注文ID');
            $table->integer('before_tax_purchase_price')->comment('税抜購入価格');
            $table->integer('purchase_price')->comment('税込購入価格');
            $table->integer('purchase_price')->comment('税込購入価格');
            $table->string('post_code', 20)->comment('郵便番号');
            $table->string('order_address', 255)->comment('配送先住所');
            $table->string('family_name', 50)->comment('姓');
            $table->string('first_name', 50)->comment('名');
            $table->text('memo')->nullable()->comment('メモ');
            $table->unsignedBigInteger('user_id')->comment('ユーザーID');
            $table->unsignedBigInteger('order_status_id')->comment('注文ステータスID');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
