<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donhang;
use App\Models\ChitietDonhang;
use App\Models\Sanpham;
use App\Models\CartItem; // nếu bạn dùng bảng cart_items
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();

        // Lấy giỏ hàng của user từ DB
        $cartItems = CartItem::where('user_id', $user->id)->get();

        if($cartItems->isEmpty()) {
            return response()->json(['error' => 'Giỏ hàng trống!'], 400);
        }

        DB::beginTransaction();

        try {
            // Tính tổng tiền
            $total = $cartItems->sum(function($item){
                return $item->gia * $item->soluong;
            });

            // Tạo đơn hàng
            $donhang = Donhang::create([
                'user_id' => $user->id,
                'tong_tien' => $total,
                'trang_thai' => 'pending' // thay 'moi' bằng 'pending'
            ]);

            // Tạo chi tiết đơn hàng
            foreach($cartItems as $item) {
                ChitietDonhang::create([
                    'donhang_id' => $donhang->id,
                    'sanpham_id' => $item->masp,
                    'so_luong' => $item->soluong,
                    'don_gia' => $item->gia
                ]);

                // Cập nhật tồn kho
                $product = Sanpham::find($item->masp);
                if($product) {
                    $product->tonkho -= $item->soluong;
                    $product->save();
                }
            }

            // Xóa giỏ hàng
            CartItem::where('user_id', $user->id)->delete();

            DB::commit();

            return response()->json([
                'success' => 'Đặt hàng thành công!',
                'donhang_id' => $donhang->id
            ]);

        } catch(\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
        }
    }
}
