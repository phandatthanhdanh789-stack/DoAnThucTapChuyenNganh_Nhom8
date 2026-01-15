<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SanPham;


class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'san_pham_id',
        'quantity',
    ];
    // Quan hệ với sản phẩm
    public function product()
    {
        return $this->belongsTo(SanPham::class, 'san_pham_id');
    }
}