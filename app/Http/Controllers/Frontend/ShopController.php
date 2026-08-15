<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display product catalog with AJIO-style faceted filters.
     */
    public function index(Request $request)
    {
        $categories = Category::where('status', true)->with('subCategories')->get();
        $brands = Brand::where('status', true)->get();

        $query = Product::where('status', true)->with(['category', 'brand', 'images', 'reviews']);

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$search}%"));
            });
        }

        $activeCategory = null;
        if ($request->filled('category')) {
            $catId = $request->category;
            $activeCategory = is_numeric($catId) ? Category::with('subCategories')->find($catId) : Category::with('subCategories')->where('slug', $catId)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        $activeSubCategory = null;
        if ($request->filled('subcategory')) {
            $subId = $request->subcategory;
            $activeSubCategory = is_numeric($subId) ? SubCategory::find($subId) : SubCategory::where('slug', $subId)->first();
            if ($activeSubCategory) {
                $query->where('sub_category_id', $activeSubCategory->id);
            }
        }

        // Brand Filter (Multiple selection array)
        if ($request->filled('brands') && is_array($request->brands)) {
            $query->whereIn('brand_id', $request->brands);
        }

        // Price Filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float)$request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float)$request->max_price);
        }

        // Discount Filter (On Sale)
        if ($request->boolean('on_sale')) {
            $query->whereNotNull('sale_price')->where('sale_price', '>', 0);
        }

        // In Stock Filter
        if ($request->boolean('in_stock')) {
            $query->where('quantity', '>', 0);
        }

        // Sorting
        switch ($request->get('sort', 'latest')) {
            case 'price_low_high':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $products = $query->get();
        $totalProductsCount = $products->count();

        return view('frontend.shop.index', compact('products', 'categories', 'brands', 'totalProductsCount', 'activeCategory', 'activeSubCategory'));
    }

    /**
     * Display product detail view.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'images', 'reviews.user']);

        $relatedProducts = Product::where('status', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'images', 'reviews'])
            ->take(4)
            ->get();

        return view('frontend.shop.show', compact('product', 'relatedProducts'));
    }

    /**
     * Live search product and department suggestions API.
     */
    public function suggestions(Request $request)
    {
        $search = trim($request->get('q', ''));
        if (strlen($search) < 1) {
            return response()->json([
                'products' => [],
                'categories' => [],
                'total' => 0,
                'all_url' => route('shop.index')
            ]);
        }

        $products = Product::where('status', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            })
            ->with(['brand', 'category'])
            ->take(6)
            ->get()
            ->map(function ($product) {
                $image = $product->image
                    ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image))
                    : asset('admin/img/placeholder.png');

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->brand->name ?? '',
                    'category' => $product->category->name ?? '',
                    'price' => format_currency($product->discounted_price),
                    'original_price' => $product->discounted_price < $product->price ? format_currency($product->price) : null,
                    'discount' => $product->discount_percentage,
                    'image' => $image,
                    'url' => route('shop.show', $product->id),
                ];
            });

        $categories = Category::where('status', true)
            ->where('name', 'like', "%{$search}%")
            ->take(4)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'url' => route('shop.index', ['category' => $category->id]),
                ];
            });

        $total = Product::where('status', true)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            })
            ->count();

        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'total' => $total,
            'all_url' => route('shop.index', ['search' => $search]),
        ]);
    }
}
