<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Donhang;   // dùng để liên kết đơn hàng
use App\Models\SanPham;  // dùng để liên kết sản phẩm

class ChitietDonhang extends Model
{
    use HasFactory;

    //  Tên bảng trong database
    protected $table = 'chitiet_donhang';

    //  Các cột cho phép insert dữ liệu
    protected $fillable = [
        'donhang_id',  // ID đơn hàng
        'sanpham_id',  // ID sản phẩm
        'so_luong',    // Số lượng sản phẩm
        'don_gia',     // Giá tại thời điểm mua
    ];

    
    public function donhang()
    {
        return $this->belongsTo(Donhang::class, 'donhang_id');
    }

    
    public function sanpham()
    {
        return $this->belongsTo(SanPham::class, 'sanpham_id');
    }
}
