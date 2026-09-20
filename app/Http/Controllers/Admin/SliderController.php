<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Schema\Blueprint;

class SliderController extends Controller
{
    /**
     * Ensure sliders database table exists automatically.
     */
    protected function ensureSlidersTableExists(): void
    {
        if (!Schema::hasTable('sliders')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {}

            if (!Schema::hasTable('sliders')) {
                try {
                    Schema::create('sliders', function (Blueprint $table) {
                        $table->id();
                        $table->string('badge')->nullable();
                        $table->string('title');
                        $table->string('subtitle')->nullable();
                        $table->text('description')->nullable();
                        $table->string('image');
                        $table->string('mobile_image')->nullable();
                        $table->string('btn_text')->nullable();
                        $table->string('btn_link')->nullable();
                        $table->string('btn_text_2')->nullable();
                        $table->string('btn_link_2')->nullable();
                        $table->string('text_color', 20)->default('light');
                        $table->string('text_position', 20)->default('left');
                        $table->integer('serial_number')->default(0);
                        $table->boolean('status')->default(true);
                        $table->timestamps();
                    });

                    Artisan::call('db:seed', ['--class' => 'SliderSeeder', '--force' => true]);
                } catch (\Throwable $e) {}
            }
        }
    }

    /**
     * Display a listing of the hero sliders.
     */
    public function index(Request $request)
    {
        $this->ensureSlidersTableExists();

        $perPage = in_array((int)$request->per_page, [10, 25, 50, 100]) ? (int)$request->per_page : 10;

        $query = Slider::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $sliders = $query->orderBy('serial_number', 'asc')->orderBy('id', 'asc')->paginate($perPage)->withQueryString();

        return view('admin.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new slider.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created slider in storage.
     */
    public function store(Request $request)
    {
        $this->ensureSlidersTableExists();

        $request->validate([
            'title'          => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'badge'          => 'nullable|string|max:100',
            'description'    => 'nullable|string|max:1000',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'image_url'      => 'nullable|string|max:1000',
            'mobile_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'mobile_image_url' => 'nullable|string|max:1000',
            'btn_text'       => 'nullable|string|max:100',
            'btn_link'       => 'nullable|string|max:255',
            'btn_text_2'     => 'nullable|string|max:100',
            'btn_link_2'     => 'nullable|string|max:255',
            'text_color'     => 'required|in:dark,light',
            'text_position'  => 'required|in:left,center,right',
            'serial_number'  => 'required|integer|min:0',
            'status'         => 'required|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sliders', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        if (!$imagePath) {
            return back()->withInput()->withErrors(['image' => 'Please provide a desktop banner image file or image URL.']);
        }

        $mobileImagePath = null;
        if ($request->hasFile('mobile_image')) {
            $mobileImagePath = $request->file('mobile_image')->store('sliders', 'public');
        } elseif ($request->filled('mobile_image_url')) {
            $mobileImagePath = $request->mobile_image_url;
        }

        Slider::create([
            'title'          => $request->title,
            'subtitle'       => $request->subtitle,
            'badge'          => $request->badge,
            'description'    => $request->description,
            'image'          => $imagePath,
            'mobile_image'   => $mobileImagePath,
            'btn_text'       => $request->btn_text ?: 'Shop Now',
            'btn_link'       => $request->btn_link ?: '/shop',
            'btn_text_2'     => $request->btn_text_2,
            'btn_link_2'     => $request->btn_link_2,
            'text_color'     => $request->text_color,
            'text_position'  => $request->text_position,
            'serial_number'  => (int)$request->serial_number,
            'status'         => (bool)$request->status,
        ]);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    /**
     * Show the form for editing the specified slider.
     */
    public function edit(Slider $slider)
    {
        $this->ensureSlidersTableExists();
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified slider in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $this->ensureSlidersTableExists();

        $request->validate([
            'title'          => 'required|string|max:255',
            'subtitle'       => 'nullable|string|max:255',
            'badge'          => 'nullable|string|max:100',
            'description'    => 'nullable|string|max:1000',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'image_url'      => 'nullable|string|max:1000',
            'mobile_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp,svg,gif,avif|max:10240',
            'mobile_image_url' => 'nullable|string|max:1000',
            'btn_text'       => 'nullable|string|max:100',
            'btn_link'       => 'nullable|string|max:255',
            'btn_text_2'     => 'nullable|string|max:100',
            'btn_link_2'     => 'nullable|string|max:255',
            'text_color'     => 'required|in:dark,light',
            'text_position'  => 'required|in:left,center,right',
            'serial_number'  => 'required|integer|min:0',
            'status'         => 'required|boolean',
        ]);

        $data = [
            'title'          => $request->title,
            'subtitle'       => $request->subtitle,
            'badge'          => $request->badge,
            'description'    => $request->description,
            'btn_text'       => $request->btn_text ?: 'Shop Now',
            'btn_link'       => $request->btn_link ?: '/shop',
            'btn_text_2'     => $request->btn_text_2,
            'btn_link_2'     => $request->btn_link_2,
            'text_color'     => $request->text_color,
            'text_position'  => $request->text_position,
            'serial_number'  => (int)$request->serial_number,
            'status'         => (bool)$request->status,
        ];

        if ($request->hasFile('image')) {
            if ($slider->image && !str_starts_with($slider->image, 'http') && Storage::disk('public')->exists($slider->image)) {
                Storage::disk('public')->delete($slider->image);
            }
            $data['image'] = $request->file('image')->store('sliders', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        if ($request->hasFile('mobile_image')) {
            if ($slider->mobile_image && !str_starts_with($slider->mobile_image, 'http') && Storage::disk('public')->exists($slider->mobile_image)) {
                Storage::disk('public')->delete($slider->mobile_image);
            }
            $data['mobile_image'] = $request->file('mobile_image')->store('sliders', 'public');
        } elseif ($request->filled('mobile_image_url')) {
            $data['mobile_image'] = $request->mobile_image_url;
        }

        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    /**
     * Remove the specified slider from storage.
     */
    public function destroy(Slider $slider)
    {
        if ($slider->image && Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }
        if ($slider->mobile_image && Storage::disk('public')->exists($slider->mobile_image)) {
            Storage::disk('public')->delete($slider->mobile_image);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }

    /**
     * Toggle the status of the specified slider.
     */
    public function toggleStatus(Slider $slider)
    {
        $slider->update(['status' => !$slider->status]);

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $slider->status,
                'message' => 'Slider status updated successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Slider status updated successfully.');
    }
}
