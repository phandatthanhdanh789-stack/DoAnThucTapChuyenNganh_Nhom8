<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chitiet_donhang', function (Blueprint $table) {
            $table->bigIncrements('id');             // id chi tiết
            $table->unsignedBigInteger('donhang_id'); // id đơn hàng
            $table->unsignedBigInteger('sanpham_id'); // id sản phẩm
            $table->integer('so_luong');
            $table->decimal('don_gia', 10, 2);      // giá từng sản phẩm
            $table->timestamps();

            $table->foreign('donhang_id')->references('id')->on('donhang')->onDelete('cascade');
            $table->foreign('sanpham_id')->references('id')->on('san_pham')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chitiet_donhang');
    }
};
