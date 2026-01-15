<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donhang;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Lấy danh sách đơn hàng + thông tin khách hàng
     */
    public function index()
    {
        $orders = Donhang::with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id'         => $order->id,
                    'khach_hang' => $order->user?->name ?? 'Không rõ',
                    'email'      => $order->user?->email ?? '',
                    'tong_tien'  => $order->tong_tien,
                    'trang_thai' => strtolower(trim($order->trang_thai)), // chuẩn hóa
                    'ngay_dat'   => $order->created_at->format('d/m/Y'),
                ];
            });

        return response()->json($orders);
    }

    /**
     * Cập nhật trạng thái đơn hàng (paid / cancelled)
     */
    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'trang_thai' => 'required|in:paid,cancelled'
    ]);

    $order = Donhang::findOrFail($id);

    // Chuẩn hóa trạng thái
    $currentStatus = strtolower(trim($order->trang_thai));
    $newStatus     = strtolower(trim($request->trang_thai));

    // Chỉ cập nhật nếu đang pending
    if ($currentStatus === 'pending') {
        $order->trang_thai = $newStatus;
        $order->save();
    }

    // Trả thông báo thành công dù đơn đã xử lý
    return response()->json([
        'message' => 'Cập nhật trạng thái đơn hàng thành công'
    ]);
}


    /**
     * Lấy tổng doanh thu từ các đơn đã thanh toán
     */
    public function getRevenue()
    {
        $revenue = Donhang::whereRaw("LOWER(TRIM(trang_thai)) = 'paid'")
                           ->sum('tong_tien');

        return response()->json([
            'revenue' => $revenue
        ]);
    }
}
