<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShoppingcartTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Lấy tên bảng từ config, fallback 'shoppingcart'
        $tableName = config('cart.database.table', 'shoppingcart');

        Schema::create($tableName, function (Blueprint $table) {
            // Giảm độ dài identifier và instance xuống 100 ký tự để tránh lỗi MySQL
            $table->string('identifier', 100);
            $table->string('instance', 100);
            $table->longText('content');
            $table->nullableTimestamps();

            // Set primary key cho 2 cột
            $table->primary(['identifier', 'instance']);

            // Đặt charset và collation an toàn với index
            $table->charset = 'utf8';
            $table->collation = 'utf8_unicode_ci';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists(config('cart.database.table', 'shoppingcart'));
    }
}
