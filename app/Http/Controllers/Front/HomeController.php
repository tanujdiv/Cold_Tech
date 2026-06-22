<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;


class HomeController extends Controller
{


    public function home()
    {
        $setting = Setting::first();

        $sliders = Slider::where('status', 1)
            ->orderBy('sort_order')
            ->get();

        $featuredCategories = Category::where('status', 1)
            ->where('featured', 1)
            ->latest()
            ->take(8)
            ->get();

        $featuredProducts = Product::with([
            'images',
            'category'
        ])
            ->where('status', 1)
            ->where('featured', 1)
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with('images')
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        $bestSellingProducts = Product::with('images')
            ->where('status', 1)
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        return view(
            'front.home',
            compact(
                'setting',
                'sliders',
                'featuredCategories',
                'featuredProducts',
                'latestProducts',
                'bestSellingProducts'
            )
        );
    }

    public function products(Request $request)
    {
        $query = Product::with('images', 'category')
            ->where('status', 1);

        if ($request->filled('search')) {

            $query->where(
                'name',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('category')) {

            $query->where(
                'category_id',
                $request->category
            );
        }

        $products = $query
            ->latest()
            ->paginate(12);

        $categories = Category::where(
            'status',
            1
        )->get();

        return view(
            'front.products.index',
            compact(
                'products',
                'categories'
            )
        );
    }

    public function show(Product $product)
    {
        $product->load([
            'images',
            'reviews.user',
            'buttons.targetProduct'
        ]);

        $averageRating =
            round(
                $product->reviews()
                    ->avg('rating'),
                1
            );

        $totalReviews =
            $product->reviews()
            ->count();

        return view(
            'front.products.show',
            compact(
                'product',
                'averageRating',
                'totalReviews'
            )
        );
    }

    public function category(Category $category)
    {
        $products = $category->products()
            ->where('status', 1)
            ->paginate(12);

        $categories = Category::where('status', 1)->get();

        return view('front.products.index', compact(
            'products',
            'categories',
            'category'
        ));
    }
}
