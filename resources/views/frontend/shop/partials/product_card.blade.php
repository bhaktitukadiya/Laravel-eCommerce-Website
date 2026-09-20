<div class="col product-card-item">
    <div class="th-product-card">
        <!-- Image Wrapper with Secondary Hover Flip -->
        <div class="th-card-image-wrapper">
            <!-- Badges -->
            @if($product->discount_percentage > 0)
                <span class="th-badge th-badge-discount">-{{ $product->discount_percentage }}% OFF</span>
            @elseif($product->quantity <= 0)
                <span class="th-badge bg-secondary text-white">Sold Out</span>
            @endif

            <!-- Floating Wishlist Heart Button -->
            <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="th-wishlist-form" data-product-id="{{ $product->id }}">
                @csrf
                @php $isWish = $product->is_wishlisted; @endphp
                <button type="submit" class="th-wishlist-btn {{ $isWish ? 'active wishlisted text-danger' : '' }}" title="{{ $isWish ? 'Remove from Wishlist' : 'Save to Wishlist' }}">
                    <i class="{{ $isWish ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart' }}"></i>
                </button>
            </form>

            <!-- Product Main & Secondary Flip Images -->
            <a href="{{ route('shop.show', $product->id) }}">
                @php
                    $mainImg = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                    $secImg = ($product->images && $product->images->first()) ? asset('storage/' . $product->images->first()->image_path) : $mainImg;
                @endphp
                <img src="{{ $mainImg }}" class="img-primary" alt="{{ $product->name }}">
                <img src="{{ $secImg }}" class="img-hover-reveal" alt="{{ $product->name }}">
            </a>

            <!-- Hover Action Bar (Quick View + Add To Bag) -->
            <div class="th-card-actions">
                <button type="button" class="th-action-btn" onclick='openQuickView({
                    id: {{ $product->id }},
                    name: @json($product->name),
                    brand: @json($product->brand->name ?? "Brand"),
                    priceFormatted: @json(format_currency($product->discounted_price)),
                    originalPriceFormatted: @json($product->discounted_price < $product->price ? format_currency($product->price) : null),
                    discountPercentage: {{ $product->discount_percentage ?? 0 }},
                    image: @json($mainImg),
                    description: @json($product->description ? \Illuminate\Support\Str::limit($product->description, 140) : "Crafted with premium materials for timeless everyday style.")
                })'>
                    <i class="fa-regular fa-eye"></i> Quick View
                </button>

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0 flex-grow-1">
                    @csrf
                    <button type="submit" class="th-action-btn w-100" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                        <i class="fa-solid fa-cart-plus"></i> Add To Bag
                    </button>
                </form>
            </div>
        </div>

        <!-- Product Meta -->
        <div>
            <small class="th-card-brand">{{ $product->brand->name ?? 'Apparel' }}</small>
            <h6 class="th-card-title mb-1">
                <a href="{{ route('shop.show', $product->id) }}" class="text-dark">{{ $product->name }}</a>
            </h6>

            <!-- Rating Stars -->
            <div class="d-flex align-items-center gap-1 mb-1 text-warning" style="font-size: 0.7rem;">
                @for($s = 1; $s <= 5; $s++)
                    <i class="fa {{ $s <= round($product->reviews->avg('rating') ?: 5) ? 'fa-star' : 'fa-star text-muted text-opacity-25' }}"></i>
                @endfor
                <span class="text-muted ms-1">({{ $product->reviews->count() }})</span>
            </div>

            <!-- Price Breakdown -->
            <div class="th-card-price">
                <span>{{ format_currency($product->discounted_price) }}</span>
                @if($product->discounted_price < $product->price)
                    <span class="original-price">{{ format_currency($product->price) }}</span>
                @endif
            </div>
        </div>
    </div>
</div>
