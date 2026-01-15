<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SanPham extends Model
{
    protected $table = 'san_pham';

    // 👈 tắt tự động created_at & updated_at
    public $timestamps = false;

    // 👈 các cột có thể điền bằng mass assignment
    protected $fillable = ['ten_san_pham','gia', 'loai', 'hinh', 'slug'];

    // 👈 tự động tạo slug khi thêm hoặc sửa
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->ten_san_pham) . '-' . uniqid();
            }
        });

        static::updating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->ten_san_pham) . '-' . uniqid();
            }
        });
    }
}
