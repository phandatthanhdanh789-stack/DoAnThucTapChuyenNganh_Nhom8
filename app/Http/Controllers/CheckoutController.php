<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;          // Model giỏ hàng (lưu DB)
use App\Models\Donhang;           // Model đơn hàng
use App\Models\ChitietDonhang;    // Model chi tiết đơn hàng
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Hiển thị trang checkout
     */
    public function index()
    {
        $user = Auth::user(); // Lấy thông tin user đang đăng nhập

        if (!$user) {
            return redirect()->route('login'); // Nếu chưa đăng nhập, redirect sang login
        }

        // Lấy toàn bộ sản phẩm trong giỏ hàng của user, kèm thông tin product
        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        // Trả dữ liệu tới view checkout.index
        return view('checkout.index', compact('cartItems'));
    }

    /**
     * Xử lý lưu đơn hàng khi bấm thanh toán
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user(); // Lấy user đang đăng nhập

            if (!$user) {
                // Nếu chưa đăng nhập, trả về JSON lỗi
                return response()->json(['error' => 'Bạn cần đăng nhập'], 401);
            }

            // Lấy giỏ hàng của user từ DB, kèm thông tin sản phẩm
            $cartItems = CartItem::with('product')
                ->where('user_id', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                // Nếu giỏ hàng rỗng, trả về lỗi
                return response()->json(['error' => 'Giỏ hàng rỗng'], 400);
            }

            // Tính tổng tiền của đơn hàng
            $total = 0;
            foreach ($cartItems as $item) {
                if (!$item->product) {
                    // Bỏ qua sản phẩm đã bị xóa để tránh lỗi
                    continue;
                }
                $price = $item->product->gia_ban ?? $item->product->gia;
                $total += $price * $item->quantity;
            }

            // Tạo đơn hàng (Donhang)
            $donhang = Donhang::create([
                'user_id' => $user->id,
                'tong_tien' => $total,
                'trang_thai' => 'pending', // trạng thái mới
            ]);

            // Tạo chi tiết đơn hàng cho từng sản phẩm trong giỏ
            foreach ($cartItems as $item) {
                if (!$item->product) {
                    // Bỏ qua nếu sản phẩm đã bị xóa
                    continue;
                }

                ChitietDonhang::create([
                    'donhang_id' => $donhang->id,        // Liên kết với đơn hàng vừa tạo
                    'sanpham_id' => $item->san_pham_id,  // ID sản phẩm
                    'so_luong'   => $item->quantity,    // Số lượng
                    'don_gia'    => $item->product->gia_ban ?? $item->product->gia, // Giá sản phẩm
                ]);
            }

            // Xóa giỏ hàng của user sau khi thanh toán xong
            CartItem::where('user_id', $user->id)->delete();

            // Trả về JSON thành công và ID đơn hàng vừa tạo
            return response()->json([
                'success' => 'Đặt hàng thành công!',
                'donhang_id' => $donhang->id,
            ]);

        } catch (\Exception $e) {
            // Ghi log lỗi để debug
            \Log::error('Checkout error: '.$e->getMessage());

            // Trả về lỗi JSON nếu có exception
            return response()->json(['error' => 'Có lỗi xảy ra: '.$e->getMessage()], 500);
        }
    }
}
