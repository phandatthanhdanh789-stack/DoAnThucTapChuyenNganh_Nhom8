<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SanPham;
use Inertia\Inertia;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $allProducts = SanPham::all()->map(function ($product) {

            $image = null;

            if (!empty($product->hinh)) {
                if (Str::startsWith($product->hinh, '/img')) {
                    // Ảnh cũ: public/img/...
                    $image = asset($product->hinh);
                } else {
                    // Ảnh mới: storage/app/public/...
                    $image = asset('storage/app/public/' . $product->hinh);
                }
            }

            return [
                'id'           => $product->id,
                'ten_san_pham' => $product->ten_san_pham,
                'gia'          => $product->gia,
                'loai'         => $product->loai,
                'slug'         => $product->slug,
                'image'        => $image,
            ];
        });

        $featuredProducts = $allProducts;

        $banhKem   = $allProducts->where('loai', 'banhkem')->values();
        $banhNuong = $allProducts->where('loai', 'banhnuong')->values();
        $banhMay   = $allProducts->where('loai', 'banhmay')->values();

        $section = $request->route('section') ?? 'home';

        return Inertia::render('User/index', [
            'featuredProducts' => $featuredProducts,
            'banhKem'          => $banhKem,
            'banhNuong'        => $banhNuong,
            'banhMay'          => $banhMay,
            'allProducts'      => $allProducts,
            'currentSection'   => $section,
            'authUser'         => auth()->user(),
            'canLogin'         => RouteFacade::has('login'),
            'canRegister'      => RouteFacade::has('register'),
            'laravelVersion'   => Application::VERSION,
            'phpVersion'       => PHP_VERSION,
        ]);
    }
}
