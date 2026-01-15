<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = User::withCount('donhangs')
            ->withSum('donhangs as tong_tien', 'tong_tien')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($u) {
                return [
                    'id'        => $u->id,
                    'ten'       => $u->name,
                    'email'     => $u->email,
                    'ngay_tao'  => $u->created_at->format('d/m/Y'),
                    'so_don'    => $u->donhangs_count,
                    'tong_tien' => $u->tong_tien ?? 0
                ];
            });

        return response()->json(['data' => $customers]);
    }

    public function showOrders($id)
    {
        $user = User::with(['donhangs.chitiets.sanpham'])->findOrFail($id);
        $orders = $user->donhangs->map(function ($order) {
            $ten_san_phams = $order->chitiets->map(function ($ct) {
                return $ct->sanpham ? $ct->sanpham->ten_san_pham : 'Sản phẩm đã xóa';
            })->implode(', ');

            return [
                'id'         => $order->id,
                'ngay_dat'   => $order->created_at->format('d/m/Y H:i'),
                'tong_tien'  => $order->tong_tien,
                'trang_thai' => $order->trang_thai,
                'chi_tiet'   => $ten_san_phams
            ];
        });
        return response()->json($orders);
    }
}