<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donhang', function (Blueprint $table) {
            $table->bigIncrements('id');         // id đơn hàng
            $table->unsignedBigInteger('user_id'); // người đặt
            $table->decimal('tong_tien', 10, 2); // tổng tiền
            $table->string('trang_thai')->default('moi'); // trạng thái đơn
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donhang');
    }
};
