<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Ensure banner_image column exists in categories table (self-healing).
     */
    private function ensureBannerImageColumnExists(): void
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('categories') && !\Illuminate\Support\Facades\Schema::hasColumn('categories', 'banner_image')) {
            \Illuminate\Support\Facades\Schema::table('categories', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('banner_image')->nullable()->after('image');
            });
        }
    }

    public function index(Request $request)
    {
        $this->ensureBannerImageColumnExists();

        $perPage = in_array((int)$request->per_page, [10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $query = Category::withCount('subCategories', 'products');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $categories = $query->latest()->paginate($perPage)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->ensureBannerImageColumnExists();
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $this->ensureBannerImageColumnExists();

        $request->validate([
            'name'             => 'required|string|max:255|unique:categories,name',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'image_url'        => 'nullable|string|max:1000',
            'banner_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'banner_image_url' => 'nullable|string|max:1000',
            'status'           => 'required|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $bannerImagePath = null;
        if ($request->hasFile('banner_image')) {
            $bannerImagePath = $request->file('banner_image')->store('categories/banners', 'public');
        } elseif ($request->filled('banner_image_url')) {
            $bannerImagePath = $request->banner_image_url;
        }

        Category::create([
            'name'         => $request->name,
            'slug'         => Str::slug($request->name),
            'image'        => $imagePath,
            'banner_image' => $bannerImagePath,
            'status'       => (bool)$request->status,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        $this->ensureBannerImageColumnExists();
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->ensureBannerImageColumnExists();

        $request->validate([
            'name'             => 'required|string|max:255|unique:categories,name,' . $category->id,
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'image_url'        => 'nullable|string|max:1000',
            'banner_image'     => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'banner_image_url' => 'nullable|string|max:1000',
            'status'           => 'required|boolean',
        ]);

        $data = [
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => (bool)$request->status,
        ];

        if ($request->hasFile('image')) {
            if ($category->image && !str_starts_with($category->image, 'http') && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        if ($request->hasFile('banner_image')) {
            if ($category->banner_image && !str_starts_with($category->banner_image, 'http') && Storage::disk('public')->exists($category->banner_image)) {
                Storage::disk('public')->delete($category->banner_image);
            }
            $data['banner_image'] = $request->file('banner_image')->store('categories/banners', 'public');
        } elseif ($request->filled('banner_image_url')) {
            $data['banner_image'] = $request->banner_image_url;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->image && !str_starts_with($category->image, 'http') && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        if ($category->banner_image && !str_starts_with($category->banner_image, 'http') && Storage::disk('public')->exists($category->banner_image)) {
            Storage::disk('public')->delete($category->banner_image);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
