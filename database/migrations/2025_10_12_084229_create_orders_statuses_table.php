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
        Schema::create('orders_statuses', function (Blueprint $table) {
            $table->id()->comment('注文ステータスID');
            $table->string('name')->comment('ステータス名');
            $table->boolean('is_valid')->default(false)->comment('アクティブフラグ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_statuses');
    }
};
