<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SanPham;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SanPhamController extends Controller
{
    /**
     * LẤY DANH SÁCH SẢN PHẨM (Index) */
    public function index(Request $request)
    {
        $query = SanPham::query();

        // Nếu có từ khóa tìm kiếm
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('ten_san_pham', 'like', "%$search%");
        }

        // Sắp xếp mới nhất trước
        $products = $query->orderBy('id', 'desc')->paginate(30);

        // Chuyển đổi hình ảnh → URL đầy đủ, thêm property 'image' dùng cho frontend
        $products->getCollection()->transform(function ($product) {
            if ($product->hinh) {
                if (Str::startsWith($product->hinh, '/img/')) {
                    // Ảnh cũ nằm trong public/img
                    $product->hinh = asset($product->hinh);
                } else {
                    // Ảnh mới lưu trong storage/app/public
                    $product->hinh = asset('storage/app/public/' . $product->hinh);
                }
                $product->image = $product->hinh; // frontend dùng product.image
            }
            return $product;
        });
        

        return response()->json($products);
    }

    /**
     * THÊM SẢN PHẨM (Store)
     * - Lưu thông tin sản phẩm + hình ảnh vào storage/public/products
     * - Trả về JSON kèm URL hình đầy đủ
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_san_pham' => 'required|string|max:255',
            'gia' => 'required|numeric',
            'loai' => 'required|string|max:100',
            'hinh' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Tạo slug unique từ tên sản phẩm
        $validated['slug'] = Str::slug($validated['ten_san_pham']) . '-' . uniqid();

        // Lưu hình vào storage/public/products
        $path = $request->file('hinh')->store('products', 'public');
        $validated['hinh'] = $path;

        $product = SanPham::create($validated);

        return response()->json([
            'message' => 'Sản phẩm đã được tạo',
            'product' => [
                'id' => $product->id,
                'ten_san_pham' => $product->ten_san_pham,
                'gia' => $product->gia,
                'loai' => $product->loai,
                'hinh' => asset('storage/app/public/' . $product->hinh),
                'image' => asset('storage/app/public/' . $product->hinh), // dùng cho frontend user
                'slug' => $product->slug,
            ],
        ], 201);
    }

    /**
     * CẬP NHẬT SẢN PHẨM (Update)*/
    public function update(Request $request, $id)
    {
        $product = SanPham::findOrFail($id);

        $validated = $request->validate([
            'ten_san_pham' => 'sometimes|string|max:255',
            'gia' => 'sometimes|numeric',
            'loai' => 'sometimes|string|max:100',
            'hinh' => 'sometimes|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Nếu đổi tên → update slug mới
        if (isset($validated['ten_san_pham'])) {
            $validated['slug'] = Str::slug($validated['ten_san_pham']) . '-' . uniqid();
        }

        // Xử lý ảnh mới
        if ($request->hasFile('hinh')) {
            // Xóa hình cũ nếu tồn tại
            if ($product->hinh && Storage::disk('public')->exists($product->hinh)) {
                Storage::disk('public')->delete($product->hinh);
            }
            // Lưu hình mới
            $path = $request->file('hinh')->store('products', 'public');
            $validated['hinh'] = $path;
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Sản phẩm đã được cập nhật',
            'product' => [
                'id' => $product->id,
                'ten_san_pham' => $product->ten_san_pham,
                'gia' => $product->gia,
                'loai' => $product->loai,
                'hinh' => $product->hinh ? asset('storage/app/public/' . $product->hinh) : null,
                'image' => $product->hinh ? asset('storage/app/public/' . $product->hinh) : null, // frontend user
                'slug' => $product->slug,
            ],
        ]);
    }

    /**
     * XÓA SẢN PHẨM (Destroy)
     * - Xóa luôn hình ảnh nếu tồn tại trong storage
     */
    public function destroy($id)
    {
        $product = SanPham::findOrFail($id);

        if ($product->hinh && Storage::disk('public')->exists($product->hinh)) {
            Storage::disk('public')->delete($product->hinh);
        }

        $product->delete();

        return response()->json([
            'message' => 'Sản phẩm đã được xóa'
        ]);
    }
}
