<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * XEM GIỎ HÀNG
     */
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->map(function ($item) {
                // ⚠️ PHÒNG TRƯỜNG HỢP SẢN PHẨM BỊ XÓA
                if (!$item->product) {
                    return null;
                }

                return [
                    'id'          => $item->id,                 // cart_items.id
                    'product_id'  => $item->product->id,
                    'name'        => $item->product->ten_san_pham,
                    'price'       => $item->product->gia_ban ?? $item->product->gia,
                    'quantity'    => $item->quantity,
                    'image'       => $item->product->hinh,
                ];
            })
            ->filter() // bỏ các item null
            ->values();

        $total = $cartItems->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return Inertia::render('User/Cart', [
            'cartItems' => $cartItems,
            'total'     => $total,
        ]);
    }

    /**
     * THÊM SẢN PHẨM VÀO GIỎ
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:san_pham,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('san_pham_id', $request->product_id)
            ->first();

        if ($cartItem) {
            // Đã tồn tại → cộng thêm số lượng
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Chưa tồn tại → tạo mới
            CartItem::create([
                'user_id'     => Auth::id(),
                'san_pham_id' => $request->product_id,
                'quantity'    => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index');
    }

    /**
     * CẬP NHẬT SỐ LƯỢNG
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        CartItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->update([
                'quantity' => $request->quantity,
            ]);

        return redirect()->back();
    }

    /**
     * XÓA SẢN PHẨM KHỎI GIỎ
     */
    public function remove($id)
    {
        CartItem::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back();
    }
}
