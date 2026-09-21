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
     * Display product catalog with YOURWISH-style faceted filters.
     */
    public function index(Request $request)
    {
        $categories = Category::where('status', true)->with('subCategories')->get();
        $brands = Brand::where('status', true)->get();

        $query = Product::where('status', true)->with(['category', 'brand', 'images', 'reviews']);

        // Search Filter (Supports 'search', 'q', 'keyword')
        $searchTerm = trim((string)$request->input('search', $request->input('q', $request->input('keyword', ''))));
        if ($searchTerm !== '') {
            $words = array_filter(explode(' ', $searchTerm));
            $query->where(function ($q) use ($searchTerm, $words) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('sku', 'like', "%{$searchTerm}%")
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$searchTerm}%"))
                  ->orWhereHas('subCategory', fn ($sc) => $sc->where('name', 'like', "%{$searchTerm}%"))
                  ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$searchTerm}%"));

                if (count($words) > 1) {
                    foreach ($words as $word) {
                        $q->orWhere('name', 'like', "%{$word}%")
                          ->orWhere('description', 'like', "%{$word}%");
                    }
                }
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

        $products = $query->paginate(12)->withQueryString();
        $totalProductsCount = $products->total();

        if ($request->ajax() || $request->wantsJson()) {
            $html = '';
            foreach ($products as $product) {
                $html .= view('frontend.shop.partials.product_card', compact('product'))->render();
            }

            return response()->json([
                'html' => $html,
                'count' => $products->count(),
                'next_page_url' => $products->nextPageUrl(),
                'has_more' => $products->hasMorePages(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'first_item' => $products->firstItem() ?? 0,
                'last_item' => $products->lastItem() ?? 0,
                'total' => $products->total(),
            ]);
        }

        return view('frontend.shop.index', compact('products', 'categories', 'brands', 'totalProductsCount', 'activeCategory', 'activeSubCategory'));
    }

    /**
     * Display product detail view.
     */
    public function show($product)
    {
        if ($product instanceof Product) {
            $productModel = $product;
        } else {
            $productModel = Product::where('slug', $product)
                ->orWhere('id', $product)
                ->first();
        }

        if (!$productModel) {
            abort(404, 'Product not found.');
        }

        $productModel->load(['category', 'brand', 'images', 'reviews.user']);

        $relatedProducts = Product::where('status', true)
            ->where('category_id', $productModel->category_id)
            ->where('id', '!=', $productModel->id)
            ->with(['brand', 'images', 'reviews'])
            ->take(4)
            ->get();

        return view('frontend.shop.show', ['product' => $productModel, 'relatedProducts' => $relatedProducts]);
    }

    /**
     * Live search product and department suggestions API.
     */
    public function suggestions(Request $request)
    {
        $search = trim((string)$request->input('q', $request->input('search', '')));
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
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('subCategory', fn ($sc) => $sc->where('name', 'like', "%{$search}%"));
            })
            ->with(['brand', 'category'])
            ->take(6)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'brand' => $product->brand->name ?? '',
                    'category' => $product->category->name ?? '',
                    'price' => format_currency($product->discounted_price),
                    'original_price' => $product->discounted_price < $product->price ? format_currency($product->price) : null,
                    'discount' => $product->discount_percentage,
                    'image' => $product->primary_image_url,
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
                  ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('subCategory', fn ($sc) => $sc->where('name', 'like', "%{$search}%"));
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
