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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name',255)->comment('商品名');
            $table->integer('sales_price')->comment('税込価格');
            $table->integer('before_tax_price')->comment('税抜価格');
            $table->date('published_date')->comment('掲載開始日');
            $table->date('display_end_date')->nullable()->comment('掲載終了日');
            $table->boolean('is_displayable')->default(true)->comment('掲載可否');
            $table->text('description')->nullable()->comment('商品説明');
            $table->text('memo')->nullable()->comment('メモ');
            $table->string('item_sex')->nullable()->comment('商品性別');
            $table->unsignedBigInteger('category_id')->comment('カテゴリID');
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at
        });
    }

    /**
     * Reverse the migrations.
     * 
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
