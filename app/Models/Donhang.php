<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;              // dùng để lấy thông tin khách hàng
use App\Models\ChitietDonhang;    // dùng để lấy danh sách sản phẩm trong đơn   

class Donhang extends Model
{
    use HasFactory;

    //  Tên bảng trong database
    protected $table = 'donhang';

    //  Các cột cho phép gán dữ liệu hàng loạt (create)
    protected $fillable = [
        'user_id',     // ID khách hàng
        'tong_tien',   // Tổng tiền của đơn hàng
        'trang_thai',  // Trạng thái đơn (moi, dang_xu_ly, hoan_thanh...)
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    
    public function chitiets()
    {
        return $this->hasMany(ChitietDonhang::class, 'donhang_id');
    }
    public function setTrangThaiAttribute($value)
    {
    $this->attributes['trang_thai'] = strtolower(trim($value));
    }

}
