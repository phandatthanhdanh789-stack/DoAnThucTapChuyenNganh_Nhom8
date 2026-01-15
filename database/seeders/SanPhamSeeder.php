<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SanPham;
use Illuminate\Support\Str;

class SanPhamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sanPhams = [
            // ===== BÁNH KEM =====
            ['ten_san_pham' => 'Bánh kem cam', 'gia' => 220000, 'loai' => 'banhkem', 'hinh' => '/img/banh_kem_cam.png'],
            ['ten_san_pham' => 'Bánh kem đào', 'gia' => 250000, 'loai' => 'banhkem', 'hinh' => '/img/banh_kem_dao.png'],
            ['ten_san_pham' => 'Bánh kem việt quất', 'gia' => 300000, 'loai' => 'banhkem', 'hinh' => '/img/banh_kem_vietquat.png'],

            // ===== BÁNH NƯỚNG =====
            ['ten_san_pham' => 'Bánh sừng bò', 'gia' => 50000, 'loai' => 'banhnuong', 'hinh' => '/img/banhsungbo.png'],
            ['ten_san_pham' => 'Bánh sừng bò dâu', 'gia' => 50000, 'loai' => 'banhnuong', 'hinh' => '/img/banhsungbodautay.png'],
            ['ten_san_pham' => 'Bánh sừng bò socola', 'gia' => 50000, 'loai' => 'banhnuong', 'hinh' => '/img/banhsungbosocola.png'],

            // ===== BÁNH MÂY =====
            ['ten_san_pham' => 'Bánh mây việt quất', 'gia' => 300000, 'loai' => 'banhmay', 'hinh' => '/img/banh_may_vietquat.png'],
            ['ten_san_pham' => 'Bánh mây dâu', 'gia' => 300000, 'loai' => 'banhmay', 'hinh' => '/img/banhmay_dau.png'],
            ['ten_san_pham' => 'Bánh mây', 'gia' => 150000, 'loai' => 'banhmay', 'hinh' => '/img/banhmay.png'],
        ];

        foreach ($sanPhams as $item) {
            // Tạo slug nếu chưa có
            $item['slug'] = Str::slug($item['ten_san_pham']) . '-' . uniqid();

            // Chỉ thêm nếu sản phẩm chưa tồn tại theo tên
            SanPham::firstOrCreate(
                ['ten_san_pham' => $item['ten_san_pham']],
                $item
            );
        }

        // ✅ An toàn: không xóa dữ liệu cũ, không bị trùng lặp
    }
}
